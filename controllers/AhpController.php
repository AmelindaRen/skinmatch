<?php
/**
 * AhpController
 * Mengelola matriks perbandingan berpasangan AHP per kategori tujuan
 */

class AhpController {

    // Tabel Random Index (RI) - Saaty
    private static $randomIndex = [
        1 => 0.00, 2 => 0.00, 3 => 0.58, 4 => 0.90, 5 => 1.12,
        6 => 1.24, 7 => 1.32, 8 => 1.41, 9 => 1.45, 10 => 1.49
    ];

    /**
     * Halaman utama AHP — daftar semua goal dengan status konfigurasi
     */
    public static function index() {
        $db = getDB();
        
        $goals = $db->query("
            SELECT kt.*, 
                   am.id as matriks_id, am.consistency_ratio, am.is_consistent, am.created_at as ahp_updated,
                   (SELECT COUNT(*) FROM kriteria_bahan kb WHERE kb.kategori_tujuan_id = kt.id) as jumlah_kriteria
            FROM kategori_tujuan kt
            LEFT JOIN ahp_matriks am ON am.kategori_tujuan_id = kt.id
            ORDER BY kt.id
        ")->fetchAll();

        $pageTitle = 'Pengaturan AHP';
        ob_start();
        include __DIR__ . '/../views/admin/ahp/index.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/admin.php';
    }

    /**
     * Halaman input matriks perbandingan berpasangan
     */
    public static function matrix($goalId) {
        $db = getDB();
        
        // Ambil data goal
        $goal = $db->prepare("SELECT * FROM kategori_tujuan WHERE id = ?");
        $goal->execute([$goalId]);
        $goal = $goal->fetch();
        
        if (!$goal) {
            setFlash('error', 'Kategori tujuan tidak ditemukan.');
            redirect('/admin/ahp');
        }

        // Ambil kriteria (bahan aktif) untuk goal ini
        $kriteria = $db->prepare("
            SELECT ba.id, ba.nama_populer 
            FROM kriteria_bahan kb
            JOIN bahan_aktif ba ON ba.id = kb.bahan_aktif_id
            WHERE kb.kategori_tujuan_id = ?
            ORDER BY ba.nama_populer
        ");
        $kriteria->execute([$goalId]);
        $kriteria = $kriteria->fetchAll();

        if (count($kriteria) < 2) {
            setFlash('error', 'Minimal 2 kriteria diperlukan untuk matriks AHP.');
            redirect('/admin/ahp');
        }

        // Cek apakah sudah ada matriks sebelumnya
        $existingMatrix = $db->prepare("SELECT * FROM ahp_matriks WHERE kategori_tujuan_id = ?");
        $existingMatrix->execute([$goalId]);
        $existingMatrix = $existingMatrix->fetch();

        $existingValues = [];
        $existingWeights = [];
        
        if ($existingMatrix) {
            // Ambil nilai perbandingan yang sudah ada
            $vals = $db->prepare("SELECT * FROM ahp_perbandingan WHERE ahp_matriks_id = ?");
            $vals->execute([$existingMatrix['id']]);
            foreach ($vals->fetchAll() as $v) {
                $existingValues[$v['bahan_id_baris'] . '_' . $v['bahan_id_kolom']] = $v['nilai_perbandingan'];
            }
            
            // Ambil bobot yang sudah ada
            $weights = $db->prepare("SELECT * FROM ahp_bobot WHERE ahp_matriks_id = ?");
            $weights->execute([$existingMatrix['id']]);
            foreach ($weights->fetchAll() as $w) {
                $existingWeights[$w['bahan_aktif_id']] = $w['nilai_bobot'];
            }
        }

        $pageTitle = 'Matriks AHP — ' . $goal['nama_tujuan'];
        ob_start();
        include __DIR__ . '/../views/admin/ahp/matrix.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/admin.php';
    }

    /**
     * Proses perhitungan AHP
     */
    public static function calculate($goalId) {
        $db = getDB();
        
        // Ambil kriteria
        $kriteria = $db->prepare("
            SELECT ba.id, ba.nama_populer 
            FROM kriteria_bahan kb
            JOIN bahan_aktif ba ON ba.id = kb.bahan_aktif_id
            WHERE kb.kategori_tujuan_id = ?
            ORDER BY ba.nama_populer
        ");
        $kriteria->execute([$goalId]);
        $kriteria = $kriteria->fetchAll();
        
        $n = count($kriteria);
        $ids = array_column($kriteria, 'id');

        // Bangun matriks dari input form
        $matrix = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                if ($i === $j) {
                    $matrix[$i][$j] = 1;
                } elseif ($i < $j) {
                    $key = 'compare_' . $ids[$i] . '_' . $ids[$j];
                    $postVal = $_POST[$key] ?? '1';
                    
                    if (strpos($postVal, '/') !== false) {
                        $parts = explode('/', $postVal);
                        $val = floatval($parts[0]) / floatval($parts[1]);
                    } else {
                        $val = floatval($postVal);
                    }
                    
                    $matrix[$i][$j] = $val;
                    $matrix[$j][$i] = 1 / $val;
                }
            }
        }

        // === PERHITUNGAN AHP ===

        // 1. Jumlah kolom
        $colSums = [];
        for ($j = 0; $j < $n; $j++) {
            $colSums[$j] = 0;
            for ($i = 0; $i < $n; $i++) {
                $colSums[$j] += $matrix[$i][$j];
            }
        }

        // 2. Normalisasi matriks
        $normalized = [];
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n; $j++) {
                $normalized[$i][$j] = $colSums[$j] > 0 ? $matrix[$i][$j] / $colSums[$j] : 0;
            }
        }

        // 3. Rata-rata baris → Eigenvector (bobot W)
        $weights = [];
        for ($i = 0; $i < $n; $i++) {
            $weights[$i] = array_sum($normalized[$i]) / $n;
        }

        // 4. Hitung λmax
        $lambdaMax = 0;
        for ($j = 0; $j < $n; $j++) {
            $lambdaMax += $colSums[$j] * $weights[$j];
        }

        // 5. Hitung CI dan CR
        $ci = ($n > 1) ? ($lambdaMax - $n) / ($n - 1) : 0;
        $ri = self::$randomIndex[$n] ?? 1.49;
        $cr = ($ri > 0) ? $ci / $ri : 0;
        $isConsistent = ($cr < 0.1);

        // === SIMPAN KE DATABASE ===
        $db->beginTransaction();
        
        try {
            // Hapus matriks lama jika ada
            $oldMatrix = $db->prepare("SELECT id FROM ahp_matriks WHERE kategori_tujuan_id = ?");
            $oldMatrix->execute([$goalId]);
            $old = $oldMatrix->fetch();
            
            if ($old) {
                $db->prepare("DELETE FROM ahp_perbandingan WHERE ahp_matriks_id = ?")->execute([$old['id']]);
                $db->prepare("DELETE FROM ahp_bobot WHERE ahp_matriks_id = ?")->execute([$old['id']]);
                $db->prepare("DELETE FROM ahp_matriks WHERE id = ?")->execute([$old['id']]);
            }

            // Simpan matriks header
            $stmt = $db->prepare("
                INSERT INTO ahp_matriks (kategori_tujuan_id, admin_id, consistency_ratio, is_consistent)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$goalId, $_SESSION['user_id'], $cr, $isConsistent]);
            $matriksId = $db->lastInsertId();

            // Simpan nilai perbandingan
            $stmtComp = $db->prepare("
                INSERT INTO ahp_perbandingan (ahp_matriks_id, bahan_id_baris, bahan_id_kolom, nilai_perbandingan)
                VALUES (?, ?, ?, ?)
            ");
            for ($i = 0; $i < $n; $i++) {
                for ($j = 0; $j < $n; $j++) {
                    $stmtComp->execute([$matriksId, $ids[$i], $ids[$j], $matrix[$i][$j]]);
                }
            }

            // Simpan bobot
            $stmtWeight = $db->prepare("
                INSERT INTO ahp_bobot (ahp_matriks_id, bahan_aktif_id, nilai_bobot)
                VALUES (?, ?, ?)
            ");
            for ($i = 0; $i < $n; $i++) {
                $stmtWeight->execute([$matriksId, $ids[$i], $weights[$i]]);
            }

            $db->commit();

            if ($isConsistent) {
                setFlash('success', 'AHP berhasil dihitung! CR = ' . number_format($cr, 4) . ' (Konsisten ✅)');
            } else {
                setFlash('error', 'AHP dihitung, tetapi TIDAK konsisten. CR = ' . number_format($cr, 4) . ' (harus < 0.1). Silakan periksa kembali nilai perbandingan.');
            }
        } catch (\Exception $e) {
            $db->rollBack();
            setFlash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }

        redirect('/admin/ahp/matrix/' . $goalId);
    }
}
