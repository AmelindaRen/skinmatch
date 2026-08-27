<?php
/**
 * RecommendController
 * Menangani proses rekomendasi produk skincare (User)
 */

class RecommendController {

    /**
     * Proses rekomendasi — terima input user, jalankan Hybrid Engine
     */
    public static function process() {
        $goalIds = $_POST['goal_ids'] ?? [];
        if (!is_array($goalIds)) $goalIds = [$goalIds];
        $goalIds = array_filter(array_map('intval', $goalIds));

        $categoryId = intval($_POST['category_id'] ?? 0);
        
        $skinTypeIds = $_POST['skin_type_ids'] ?? [];
        if (!is_array($skinTypeIds)) $skinTypeIds = [$skinTypeIds];
        $skinTypeIds = array_filter(array_map('intval', $skinTypeIds));

        // Ambil produk yang dipilih (2-5 produk)
        $productIds = [];
        for ($i = 1; $i <= 5; $i++) {
            $pid = intval($_POST['product_' . $i] ?? 0);
            if ($pid > 0) {
                $productIds[] = $pid;
            }
        }

        // Validasi
        if (empty($goalIds)) {
            setFlash('error', 'Pilih minimal 1 tujuan perawatan.');
            redirect('/');
            return;
        }
        if ($categoryId === 0) {
            setFlash('error', 'Pilih jenis produk.');
            redirect('/');
            return;
        }
        if (count($productIds) < 2) {
            setFlash('error', 'Pilih minimal 2 produk untuk dibandingkan.');
            redirect('/');
            return;
        }

        // Hapus duplikat
        $productIds = array_unique($productIds);

        // Jalankan Hybrid Engine
        require_once __DIR__ . '/../algorithms/HybridEngine.php';
        $db = getDB();
        $riwayatIds = [];

        foreach ($goalIds as $goalId) {
            $result = HybridEngine::getRecommendation($goalId, $categoryId, $productIds, $skinTypeIds);

            if (isset($result['error'])) {
                setFlash('error', $result['error']);
                redirect('/');
                return;
            }

            // Simpan ke riwayat (jenis_kulit_id tunggal di-null-kan karena pindah ke tabel relasi)
            $db->prepare("
                INSERT INTO riwayat_rekomendasi (user_id, kategori_tujuan_id, jenis_kulit_id, kategori_produk_id)
                VALUES (?, ?, NULL, ?)
            ")->execute([$_SESSION['user_id'] ?? null, $goalId, $categoryId]);
            $riwayatId = $db->lastInsertId();

            // Simpan ke riwayat_jenis_kulit
            if (!empty($skinTypeIds)) {
                $stmtSkin = $db->prepare("INSERT INTO riwayat_jenis_kulit (riwayat_rekomendasi_id, jenis_kulit_id) VALUES (?, ?)");
                foreach ($skinTypeIds as $skId) {
                    $stmtSkin->execute([$riwayatId, $skId]);
                }
            }

            // Simpan detail per produk
            foreach ($result['topsis']['ranking'] as $pid => $data) {
                $hasWarning = !empty($result['warnings'][$pid]);
                $warningMsg = $hasWarning ? implode('; ', array_column($result['warnings'][$pid], 'keterangan')) : null;

                $db->prepare("
                    INSERT INTO detail_rekomendasi (riwayat_rekomendasi_id, produk_id, nilai_preferensi, peringkat, has_warning, warning_message)
                    VALUES (?, ?, ?, ?, ?, ?)
                ")->execute([$riwayatId, $pid, $data['vi'], $data['rank'], $hasWarning, $warningMsg]);
            }
            $riwayatIds[] = $riwayatId;
        }

        // Redirect ke halaman hasil
        redirect('/recommend/result/' . implode(',', $riwayatIds));
    }

    /**
     * Tampilkan hasil rekomendasi
     */
    public static function result($idStr) {
        $db = getDB();
        $ids = array_filter(array_map('intval', explode(',', $idStr)));
        if (empty($ids)) {
            setFlash('error', 'ID hasil tidak valid.');
            redirect('/');
            return;
        }

        $allResults = [];
        require_once __DIR__ . '/../algorithms/HybridEngine.php';

        foreach ($ids as $id) {
            // Ambil riwayat
            $riwayat = $db->prepare("
                SELECT r.*, kt.nama_tujuan, kt.kode, kp.nama_kategori
                FROM riwayat_rekomendasi r
                JOIN kategori_tujuan kt ON kt.id = r.kategori_tujuan_id
                JOIN kategori_produk kp ON kp.id = r.kategori_produk_id
                WHERE r.id = ?
            ");
            $riwayat->execute([$id]);
            $riwayatData = $riwayat->fetch();

            if (!$riwayatData) continue;

            // Ambil multi jenis kulit
            $skinTypesStmt = $db->prepare("
                SELECT jk.id, jk.nama_jenis 
                FROM riwayat_jenis_kulit rjk
                JOIN jenis_kulit jk ON jk.id = rjk.jenis_kulit_id
                WHERE rjk.riwayat_rekomendasi_id = ?
            ");
            $skinTypesStmt->execute([$id]);
            $riwayatData['jenis_kulit'] = $skinTypesStmt->fetchAll();
            $skinTypeIds = array_column($riwayatData['jenis_kulit'], 'id');

            // Fallback for old history data
            if (empty($skinTypeIds) && $riwayatData['jenis_kulit_id'] != null) {
                $skinTypeIds = [$riwayatData['jenis_kulit_id']];
                $jkStmt = $db->prepare("SELECT id, nama_jenis FROM jenis_kulit WHERE id = ?");
                $jkStmt->execute([$riwayatData['jenis_kulit_id']]);
                $riwayatData['jenis_kulit'] = $jkStmt->fetchAll();
            }

            // Ambil detail ranking
            $details = $db->prepare("
                SELECT dr.*, p.nama_produk, b.nama_brand
                FROM detail_rekomendasi dr
                JOIN produk p ON p.id = dr.produk_id
                JOIN brands b ON b.id = p.brand_id
                WHERE dr.riwayat_rekomendasi_id = ?
                ORDER BY dr.peringkat ASC
            ");
            $details->execute([$id]);
            $detailsData = $details->fetchAll();

            // Ambil bahan aktif yang terdeteksi per produk
            foreach ($detailsData as &$det) {
                $kriteria = $db->prepare("
                    SELECT ba.nama_populer, pk.posisi_urutan
                    FROM produk_komposisi pk
                    JOIN bahan_aktif ba ON ba.id = pk.bahan_aktif_id
                    JOIN kriteria_bahan kb ON kb.bahan_aktif_id = ba.id AND kb.kategori_tujuan_id = ?
                    WHERE pk.produk_id = ? AND pk.bahan_aktif_id IS NOT NULL
                    ORDER BY pk.posisi_urutan ASC
                ");
                $kriteria->execute([$riwayatData['kategori_tujuan_id'], $det['produk_id']]);
                $det['detected_ingredients'] = $kriteria->fetchAll();
            }
            unset($det);

            // Re-run HybridEngine
            $productIds = array_column($detailsData, 'produk_id');
            $calcData = HybridEngine::getRecommendation(
                $riwayatData['kategori_tujuan_id'],
                $riwayatData['kategori_produk_id'],
                $productIds,
                $skinTypeIds
            );

            $allResults[] = [
                'riwayat' => $riwayatData,
                'details' => $detailsData,
                'calcData' => $calcData
            ];
        }

        if (empty($allResults)) {
            setFlash('error', 'Hasil rekomendasi tidak ditemukan.');
            redirect('/');
            return;
        }

        $categoryName = $allResults[0]['riwayat']['nama_kategori'] ?? '';
        $skinTypeNames = [];
        if (!empty($allResults[0]['riwayat']['jenis_kulit'])) {
            $skinTypeNames = array_column($allResults[0]['riwayat']['jenis_kulit'], 'nama_jenis');
        }

        $pageTitle = 'Hasil Perbandingan';

        ob_start();
        include __DIR__ . '/../views/user/result_group.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/main.php';
    }
}
