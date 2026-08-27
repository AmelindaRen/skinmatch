<?php
/**
 * AdminController
 * Dashboard admin dengan statistik
 */

class AdminController {

    public static function dashboard() {
        $db = getDB();

        // Statistik
        $stats = [
            'brands' => $db->query("SELECT COUNT(*) FROM brands")->fetchColumn(),
            'products' => $db->query("SELECT COUNT(*) FROM produk")->fetchColumn(),
            'ingredients' => $db->query("SELECT COUNT(*) FROM bahan_aktif")->fetchColumn(),
            'users' => $db->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn(),
            'goals' => $db->query("SELECT COUNT(*) FROM kategori_tujuan")->fetchColumn(),
            'ahp_configured' => $db->query("SELECT COUNT(*) FROM ahp_matriks WHERE is_consistent = 1")->fetchColumn(),
        ];

        // Produk per brand
        $produkPerBrand = $db->query("
            SELECT b.nama_brand, COUNT(p.id) as total 
            FROM brands b 
            LEFT JOIN produk p ON p.brand_id = b.id 
            GROUP BY b.id, b.nama_brand 
            ORDER BY total DESC
        ")->fetchAll();

        // Rekomendasi terbaru
        $recentRecs = $db->query("
            SELECT r.*, u.nama as user_nama, kt.nama_tujuan, kp.nama_kategori
            FROM riwayat_rekomendasi r
            LEFT JOIN users u ON u.id = r.user_id
            LEFT JOIN kategori_tujuan kt ON kt.id = r.kategori_tujuan_id
            LEFT JOIN kategori_produk kp ON kp.id = r.kategori_produk_id
            ORDER BY r.created_at DESC
            LIMIT 5
        ")->fetchAll();

        $pageTitle = 'Dashboard';
        
        ob_start();
        include __DIR__ . '/../views/admin/dashboard.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/admin.php';
    }
}
