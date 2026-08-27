<?php
/**
 * HybridEngine
 * Orchestrator yang mengintegrasikan AHP + SAW + TOPSIS
 */

require_once __DIR__ . '/SAW.php';
require_once __DIR__ . '/TOPSIS.php';

class HybridEngine {

    /**
     * Jalankan proses rekomendasi Hybrid AHP-SAW-TOPSIS
     * 
     * @param int $goalId Kategori tujuan yang dipilih
     * @param int $categoryId Kategori produk (facial wash, serum, dll)
     * @param array $productIds Array ID produk yang akan dibandingkan
     * @param array $skinTypeIds Array ID jenis kulit user (untuk warning)
     * @return array Hasil lengkap perhitungan
     */
    public static function getRecommendation($goalId, $categoryId, $productIds, $skinTypeIds = []) {
        $db = getDB();

        // =============================================
        // TAHAP 0: Validasi — Cek apakah AHP sudah dikonfigurasi
        // =============================================
        $ahpMatrix = $db->prepare("
            SELECT * FROM ahp_matriks 
            WHERE kategori_tujuan_id = ? AND is_consistent = 1
        ");
        $ahpMatrix->execute([$goalId]);
        $ahpMatrix = $ahpMatrix->fetch();

        if (!$ahpMatrix) {
            return ['error' => 'Bobot AHP untuk tujuan ini belum dikonfigurasi atau tidak konsisten. Hubungi admin.'];
        }

        // =============================================
        // TAHAP 1: Ambil bobot AHP (W)
        // =============================================
        $weightStmt = $db->prepare("
            SELECT ab.bahan_aktif_id, ab.nilai_bobot, ba.nama_populer
            FROM ahp_bobot ab
            JOIN bahan_aktif ba ON ba.id = ab.bahan_aktif_id
            WHERE ab.ahp_matriks_id = ?
        ");
        $weightStmt->execute([$ahpMatrix['id']]);
        $weightRows = $weightStmt->fetchAll();

        $weights = [];       // [bahan_aktif_id => bobot]
        $kriteriaNames = []; // [bahan_aktif_id => nama]
        foreach ($weightRows as $w) {
            $weights[$w['bahan_aktif_id']] = $w['nilai_bobot'];
            $kriteriaNames[$w['bahan_aktif_id']] = $w['nama_populer'];
        }

        $kriteriaIds = array_keys($weights);

        // =============================================
        // TAHAP 2: Bangun Matriks Keputusan (X)
        // Inversi posisi: x = 1/posisi, 0 jika tidak ada
        // =============================================
        $decisionMatrix = [];
        $productData = [];
        $positionData = []; // Data posisi asli untuk detail

        foreach ($productIds as $pid) {
            // Ambil info produk
            $prodStmt = $db->prepare("
                SELECT p.*, b.nama_brand 
                FROM produk p 
                JOIN brands b ON b.id = p.brand_id 
                WHERE p.id = ?
            ");
            $prodStmt->execute([$pid]);
            $productData[$pid] = $prodStmt->fetch();

            // Untuk setiap kriteria (bahan aktif), cari posisi di komposisi produk
            foreach ($kriteriaIds as $kId) {
                // Ambil semua INCI names untuk bahan aktif ini
                $inciStmt = $db->prepare("SELECT nama_inci FROM inci_mapping WHERE bahan_aktif_id = ?");
                $inciStmt->execute([$kId]);
                $inciNames = $inciStmt->fetchAll(PDO::FETCH_COLUMN);

                // Cari posisi bahan di komposisi produk
                $position = null;
                foreach ($inciNames as $inci) {
                    $posStmt = $db->prepare("
                        SELECT posisi_urutan FROM produk_komposisi 
                        WHERE produk_id = ? AND LOWER(TRIM(nama_bahan_label)) = LOWER(TRIM(?))
                        LIMIT 1
                    ");
                    $posStmt->execute([$pid, $inci]);
                    $pos = $posStmt->fetchColumn();
                    if ($pos !== false) {
                        $position = (int)$pos;
                        break;
                    }
                }

                // Juga cek berdasarkan bahan_aktif_id langsung
                if ($position === null) {
                    $directStmt = $db->prepare("
                        SELECT posisi_urutan FROM produk_komposisi 
                        WHERE produk_id = ? AND bahan_aktif_id = ?
                        LIMIT 1
                    ");
                    $directStmt->execute([$pid, $kId]);
                    $pos = $directStmt->fetchColumn();
                    if ($pos !== false) {
                        $position = (int)$pos;
                    }
                }

                // Inversi posisi
                $invertedValue = ($position !== null && $position > 0) ? 1 / $position : 0;
                $decisionMatrix[$pid][$kId] = $invertedValue;
                $positionData[$pid][$kId] = $position; // simpan posisi asli
            }
        }

        // =============================================
        // TAHAP 3: Normalisasi SAW
        // =============================================
        $normalizedMatrix = SAW::normalize($decisionMatrix);

        // =============================================
        // TAHAP 4: Perankingan TOPSIS
        // =============================================
        $topsisResult = TOPSIS::rank($normalizedMatrix, $weights);

        // =============================================
        // TAHAP 5: Warning System — Cek kontraindikasi
        // Mendukung multi jenis kulit
        // Kulit Kombinasi → otomatis tambah warning Kering + Berminyak
        // =============================================
        $warnings = [];
        if (!empty($skinTypeIds)) {
            // Tentukan ID jenis kulit yang perlu dicek
            $skinTypeIdsToCheck = array_map('intval', $skinTypeIds);

            // Cek apakah ada kulit Kombinasi di pilihan
            $placeholders = implode(',', array_fill(0, count($skinTypeIdsToCheck), '?'));
            $kombiStmt = $db->prepare("SELECT id FROM jenis_kulit WHERE id IN ($placeholders) AND nama_jenis LIKE '%Kombinasi%'");
            $kombiStmt->execute($skinTypeIdsToCheck);
            if ($kombiStmt->fetchColumn()) {
                // Tambahkan ID Kering dan Berminyak
                $extraStmt = $db->query("SELECT id FROM jenis_kulit WHERE nama_jenis IN ('Kering', 'Berminyak')");
                $extraIds = $extraStmt->fetchAll(PDO::FETCH_COLUMN);
                $skinTypeIdsToCheck = array_merge($skinTypeIdsToCheck, $extraIds);
            }
            $skinTypeIdsToCheck = array_unique($skinTypeIdsToCheck);

            // Ambil semua warning rules untuk jenis kulit yang relevan
            $placeholders = implode(',', array_fill(0, count($skinTypeIdsToCheck), '?'));
            $warningStmt = $db->prepare("
                SELECT k.nama_bahan_pemicu, k.nama_inci_pemicu, k.keterangan, jk.nama_jenis
                FROM kontraindikasi k
                JOIN jenis_kulit jk ON jk.id = k.jenis_kulit_id
                WHERE k.jenis_kulit_id IN ($placeholders)
            ");
            $warningStmt->execute(array_values($skinTypeIdsToCheck));
            $warningRules = $warningStmt->fetchAll();

            foreach ($productIds as $pid) {
                $prodWarnings = [];
                $compStmt = $db->prepare("
                    SELECT nama_bahan_label FROM produk_komposisi WHERE produk_id = ?
                ");
                $compStmt->execute([$pid]);
                $allIngredients = $compStmt->fetchAll(PDO::FETCH_COLUMN);

                foreach ($warningRules as $rule) {
                    $matched = false;
                    foreach ($allIngredients as $ingLabel) {
                        // Split INCI pemicu by comma (support multiple synonyms in one rule)
                        $incis = array_map('trim', explode(',', $rule['nama_inci_pemicu'] ?? ''));
                        foreach ($incis as $inci) {
                            if (!empty($inci) && stripos($ingLabel, $inci) !== false) {
                                $matched = true;
                                break 2;
                            }
                        }

                        // Split nama bahan pemicu by comma
                        $bahans = array_map('trim', explode(',', $rule['nama_bahan_pemicu'] ?? ''));
                        foreach ($bahans as $bahan) {
                            if (!empty($bahan) && stripos($ingLabel, $bahan) !== false) {
                                $matched = true;
                                break 2;
                            }
                        }
                    }

                    if ($matched) {
                        $prodWarnings[] = [
                            'bahan' => $rule['nama_bahan_pemicu'],
                            'jenis_kulit' => $rule['nama_jenis'],
                            'keterangan' => $rule['keterangan']
                        ];
                    }
                }
                $warnings[$pid] = $prodWarnings;
            }
        }

        // =============================================
        // TAHAP 6: Susun hasil akhir
        // =============================================
        // Ambil bahan aktif yang ditemukan di setiap produk
        $detectedIngredients = [];
        foreach ($productIds as $pid) {
            $detected = [];
            foreach ($kriteriaIds as $kId) {
                if ($positionData[$pid][$kId] !== null) {
                    $detected[] = $kriteriaNames[$kId] . ' (#' . $positionData[$pid][$kId] . ')';
                }
            }
            $detectedIngredients[$pid] = $detected;
        }

        return [
            'success' => true,
            'ahp_weights' => $weights,
            'kriteria_names' => $kriteriaNames,
            'decision_matrix' => $decisionMatrix,
            'position_data' => $positionData,
            'normalized_matrix' => $normalizedMatrix,
            'topsis' => $topsisResult,
            'warnings' => $warnings,
            'products' => $productData,
            'detected_ingredients' => $detectedIngredients,
            'consistency_ratio' => $ahpMatrix['consistency_ratio'],
        ];
    }
}
