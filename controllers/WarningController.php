<?php
/**
 * WarningController
 * CRUD untuk aturan kontraindikasi bahan per jenis kulit
 */

class WarningController {

    public static function index() {
        $db = getDB();
        
        $warnings = $db->query("
            SELECT k.*, jk.nama_jenis 
            FROM kontraindikasi k
            JOIN jenis_kulit jk ON jk.id = k.jenis_kulit_id
            ORDER BY jk.nama_jenis, k.nama_bahan_pemicu
        ")->fetchAll();

        // Group by jenis kulit
        $grouped = [];
        foreach ($warnings as $w) {
            $grouped[$w['nama_jenis']][] = $w;
        }

        $pageTitle = 'Kelola Kontraindikasi';
        ob_start();
        include __DIR__ . '/../views/admin/warnings/index.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/admin.php';
    }

    public static function create() {
        $db = getDB();
        $warning = null;
        $jenisKulit = $db->query("SELECT * FROM jenis_kulit ORDER BY id")->fetchAll();

        $pageTitle = 'Tambah Kontraindikasi';
        ob_start();
        include __DIR__ . '/../views/admin/warnings/form.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/admin.php';
    }

    public static function store() {
        $db = getDB();
        
        $jenisKulitId = intval($_POST['jenis_kulit_id'] ?? 0);
        $namaBahan = trim($_POST['nama_bahan_pemicu'] ?? '');
        $namaInci = trim($_POST['nama_inci_pemicu'] ?? '');
        $keterangan = trim($_POST['keterangan'] ?? '');

        if ($jenisKulitId === 0 || empty($namaBahan) || empty($keterangan)) {
            setFlash('error', 'Semua field wajib diisi.');
            redirect('/admin/warnings/create');
            return;
        }

        $db->prepare("
            INSERT INTO kontraindikasi (jenis_kulit_id, nama_bahan_pemicu, nama_inci_pemicu, keterangan)
            VALUES (?, ?, ?, ?)
        ")->execute([$jenisKulitId, $namaBahan, $namaInci ?: $namaBahan, $keterangan]);

        setFlash('success', 'Kontraindikasi "' . $namaBahan . '" berhasil ditambahkan.');
        redirect('/admin/warnings');
    }

    public static function edit($id) {
        $db = getDB();
        $id = intval($id);
        
        $warning = $db->prepare("SELECT * FROM kontraindikasi WHERE id = ?");
        $warning->execute([$id]);
        $warning = $warning->fetch();

        if (!$warning) {
            setFlash('error', 'Data tidak ditemukan.');
            redirect('/admin/warnings');
            return;
        }

        $jenisKulit = $db->query("SELECT * FROM jenis_kulit ORDER BY id")->fetchAll();

        $pageTitle = 'Edit Kontraindikasi';
        ob_start();
        include __DIR__ . '/../views/admin/warnings/form.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/admin.php';
    }

    public static function update($id) {
        $db = getDB();
        $id = intval($id);
        
        $jenisKulitId = intval($_POST['jenis_kulit_id'] ?? 0);
        $namaBahan = trim($_POST['nama_bahan_pemicu'] ?? '');
        $namaInci = trim($_POST['nama_inci_pemicu'] ?? '');
        $keterangan = trim($_POST['keterangan'] ?? '');

        if ($jenisKulitId === 0 || empty($namaBahan) || empty($keterangan)) {
            setFlash('error', 'Semua field wajib diisi.');
            redirect('/admin/warnings/edit/' . $id);
            return;
        }

        $db->prepare("
            UPDATE kontraindikasi SET jenis_kulit_id = ?, nama_bahan_pemicu = ?, nama_inci_pemicu = ?, keterangan = ?
            WHERE id = ? LIMIT 1
        ")->execute([$jenisKulitId, $namaBahan, $namaInci ?: $namaBahan, $keterangan, $id]);

        setFlash('success', 'Kontraindikasi berhasil diperbarui.');
        redirect('/admin/warnings');
    }

    public static function delete($id) {
        $db = getDB();
        $id = intval($id);
        $db->prepare("DELETE FROM kontraindikasi WHERE id = ? LIMIT 1")->execute([$id]);
        setFlash('success', 'Kontraindikasi berhasil dihapus.');
        redirect('/admin/warnings');
    }
}
