<?php
/**
 * BrandController
 * CRUD untuk data brand skincare
 */

class BrandController {

    public static function index() {
        $db = getDB();
        
        // Pagination
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 10;
        $offset = ($page - 1) * $perPage;
        
        $total = $db->query("SELECT COUNT(*) FROM brands")->fetchColumn();
        $totalPages = ceil($total / $perPage);
        
        $brands = $db->prepare("
            SELECT b.*, COUNT(p.id) as total_produk 
            FROM brands b 
            LEFT JOIN produk p ON p.brand_id = b.id 
            GROUP BY b.id 
            ORDER BY b.nama_brand ASC 
            LIMIT ? OFFSET ?
        ");
        $brands->execute([$perPage, $offset]);
        $brands = $brands->fetchAll();

        $pageTitle = 'Kelola Brand';
        ob_start();
        include __DIR__ . '/../views/admin/brands/index.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/admin.php';
    }

    public static function create() {
        $brand = null;
        $pageTitle = 'Tambah Brand';
        ob_start();
        include __DIR__ . '/../views/admin/brands/form.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/admin.php';
    }

    public static function store() {
        $nama = trim($_POST['nama_brand'] ?? '');
        
        if (empty($nama)) {
            setFlash('error', 'Nama brand harus diisi.');
            redirect('/admin/brands/create');
        }

        $db = getDB();
        $stmt = $db->prepare("INSERT INTO brands (nama_brand) VALUES (?)");
        $stmt->execute([$nama]);

        setFlash('success', 'Brand "' . $nama . '" berhasil ditambahkan.');
        redirect('/admin/brands');
    }

    public static function edit($id) {
        $db = getDB();
        $brand = $db->prepare("SELECT * FROM brands WHERE id = ?");
        $brand->execute([$id]);
        $brand = $brand->fetch();

        if (!$brand) {
            setFlash('error', 'Brand tidak ditemukan.');
            redirect('/admin/brands');
        }

        $pageTitle = 'Edit Brand';
        ob_start();
        include __DIR__ . '/../views/admin/brands/form.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/admin.php';
    }

    public static function update($id) {
        $nama = trim($_POST['nama_brand'] ?? '');
        
        if (empty($nama)) {
            setFlash('error', 'Nama brand harus diisi.');
            redirect('/admin/brands/edit/' . $id);
        }

        $db = getDB();
        $stmt = $db->prepare("UPDATE brands SET nama_brand = ? WHERE id = ?");
        $stmt->execute([$nama, $id]);

        setFlash('success', 'Brand berhasil diperbarui.');
        redirect('/admin/brands');
    }

    public static function delete($id) {
        $db = getDB();
        
        // Cek apakah brand masih punya produk
        $count = $db->prepare("SELECT COUNT(*) FROM produk WHERE brand_id = ?");
        $count->execute([$id]);
        if ($count->fetchColumn() > 0) {
            setFlash('error', 'Brand tidak dapat dihapus karena masih memiliki produk.');
            redirect('/admin/brands');
            return;
        }

        $stmt = $db->prepare("DELETE FROM brands WHERE id = ?");
        $stmt->execute([$id]);

        setFlash('success', 'Brand berhasil dihapus.');
        redirect('/admin/brands');
    }
}
