<?php
/**
 * HistoryController
 * Riwayat rekomendasi user
 * Mendukung group multi-tujuan
 */

class HistoryController {

    public static function index() {
        $db = getDB();
        $userId = $_SESSION['user_id'];

        // Ambil riwayat — kelompokkan berdasarkan group_id
        // Riwayat lama (tanpa group_id) ditampilkan per baris
        // Riwayat baru (dengan group_id) ditampilkan 1 item per group
        $history = $db->prepare("
            SELECT r.id, r.group_id, r.kategori_tujuan_id, r.kategori_produk_id, r.created_at,
                   kt.nama_tujuan, kp.nama_kategori, jk.nama_jenis,
                   (SELECT COUNT(*) FROM detail_rekomendasi dr WHERE dr.riwayat_rekomendasi_id = r.id) as jumlah_produk
            FROM riwayat_rekomendasi r
            JOIN kategori_tujuan kt ON kt.id = r.kategori_tujuan_id
            JOIN kategori_produk kp ON kp.id = r.kategori_produk_id
            LEFT JOIN jenis_kulit jk ON jk.id = r.jenis_kulit_id
            WHERE r.user_id = ?
            ORDER BY r.created_at DESC
            LIMIT 200
        ");
        $history->execute([$userId]);
        $allRows = $history->fetchAll();

        // Group by group_id
        $grouped = [];
        $seen_groups = [];
        foreach ($allRows as $row) {
            if ($row['group_id'] && isset($seen_groups[$row['group_id']])) {
                // Tambahkan tujuan ke group yang sudah ada
                $idx = $seen_groups[$row['group_id']];
                $grouped[$idx]['tujuan_list'][] = $row['nama_tujuan'];
            } else {
                $entry = [
                    'id' => $row['id'],
                    'group_id' => $row['group_id'],
                    'tujuan_list' => [$row['nama_tujuan']],
                    'nama_kategori' => $row['nama_kategori'],
                    'nama_jenis' => $row['nama_jenis'],
                    'jumlah_produk' => $row['jumlah_produk'],
                    'created_at' => $row['created_at'],
                ];

                // Ambil semua jenis kulit dari tabel relasi baru
                if ($row['group_id']) {
                    $skinStmt = $db->prepare("
                        SELECT DISTINCT jk.nama_jenis
                        FROM riwayat_jenis_kulit rjk
                        JOIN jenis_kulit jk ON jk.id = rjk.jenis_kulit_id
                        WHERE rjk.riwayat_rekomendasi_id = ?
                    ");
                    $skinStmt->execute([$row['id']]);
                    $skinNames = $skinStmt->fetchAll(PDO::FETCH_COLUMN);
                    $entry['skin_type_names'] = $skinNames;
                } else {
                    $entry['skin_type_names'] = $row['nama_jenis'] ? [$row['nama_jenis']] : [];
                }

                $grouped[] = $entry;
                if ($row['group_id']) {
                    $seen_groups[$row['group_id']] = count($grouped) - 1;
                }
            }
        }

        // Limit to 50 grouped entries
        $history = array_slice($grouped, 0, 50);

        $pageTitle = 'Riwayat Rekomendasi';
        ob_start();
        include __DIR__ . '/../views/user/history.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/main.php';
    }
}
