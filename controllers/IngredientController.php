<?php
/**
 * IngredientController
 * CRUD untuk data bahan aktif + INCI name mapping
 */

class IngredientController {

    public static function index() {
        $db = getDB();
        
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 15;
        $offset = ($page - 1) * $perPage;
        $search = trim($_GET['search'] ?? '');
        
        $where = '';
        $params = [];
        if ($search) {
            $where = "WHERE ba.nama_populer LIKE ? OR ba.fungsi_umum LIKE ?";
            $params = ["%$search%", "%$search%"];
        }
        
        $total = $db->prepare("SELECT COUNT(*) FROM bahan_aktif ba $where");
        $total->execute($params);
        $total = $total->fetchColumn();
        $totalPages = ceil($total / $perPage);
        
        $params[] = $perPage;
        $params[] = $offset;
        $stmt = $db->prepare("
            SELECT ba.* FROM bahan_aktif ba $where
            ORDER BY ba.nama_populer ASC LIMIT ? OFFSET ?
        ");
        $stmt->execute($params);
        $ingredients = $stmt->fetchAll();
        
        // Ambil INCI names dan jumlah produk untuk setiap bahan aktif
        foreach ($ingredients as &$ing) {
            $inci = $db->prepare("SELECT nama_inci FROM inci_mapping WHERE bahan_aktif_id = ?");
            $inci->execute([$ing['id']]);
            $ing['inci_names'] = $inci->fetchAll(PDO::FETCH_COLUMN);
            
            $count = $db->prepare("SELECT COUNT(DISTINCT produk_id) FROM produk_komposisi WHERE bahan_aktif_id = ?");
            $count->execute([$ing['id']]);
            $ing['total_produk'] = $count->fetchColumn();
        }
        unset($ing); // Hapus referensi untuk menghindari bug duplikasi data di loop view


        $pageTitle = 'Kelola Bahan Aktif';
        ob_start();
        include __DIR__ . '/../views/admin/ingredients/index.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/admin.php';
    }

    public static function create() {
        $db = getDB();
        $ingredient = null;
        $inciNames = [];

        $pageTitle = 'Tambah Bahan Aktif';
        ob_start();
        include __DIR__ . '/../views/admin/ingredients/form.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/admin.php';
    }

    public static function store() {
        $db = getDB();
        
        $nama = trim($_POST['nama_populer'] ?? '');
        $fungsi = trim($_POST['fungsi_umum'] ?? '');
        $inciText = trim($_POST['inci_names'] ?? '');
        
        if (empty($nama)) {
            setFlash('error', 'Nama bahan aktif harus diisi.');
            redirect('/admin/ingredients/create');
        }

        $stmt = $db->prepare("INSERT INTO bahan_aktif (nama_populer, fungsi_umum) VALUES (?, ?)");
        $stmt->execute([$nama, $fungsi]);
        $bahanId = $db->lastInsertId();

        // Simpan INCI names
        self::saveInciNames($db, $bahanId, $inciText);

        setFlash('success', 'Bahan aktif "' . $nama . '" berhasil ditambahkan.');
        redirect('/admin/ingredients');
    }

    public static function edit($id) {
        $db = getDB();
        
        $ingredient = $db->prepare("SELECT * FROM bahan_aktif WHERE id = ?");
        $ingredient->execute([$id]);
        $ingredient = $ingredient->fetch();

        if (!$ingredient) {
            setFlash('error', 'Bahan aktif tidak ditemukan.');
            redirect('/admin/ingredients');
        }

        $inciNames = $db->prepare("SELECT nama_inci FROM inci_mapping WHERE bahan_aktif_id = ?");
        $inciNames->execute([$id]);
        $inciNames = $inciNames->fetchAll(PDO::FETCH_COLUMN);

        $pageTitle = 'Edit Bahan Aktif';
        ob_start();
        include __DIR__ . '/../views/admin/ingredients/form.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/admin.php';
    }

    public static function update($id) {
        $db = getDB();
        
        $nama = trim($_POST['nama_populer'] ?? '');
        $fungsi = trim($_POST['fungsi_umum'] ?? '');
        $inciText = trim($_POST['inci_names'] ?? '');
        
        if (empty($nama)) {
            setFlash('error', 'Nama bahan aktif harus diisi.');
            redirect('/admin/ingredients/edit/' . $id);
        }

        $stmt = $db->prepare("UPDATE bahan_aktif SET nama_populer = ?, fungsi_umum = ? WHERE id = ?");
        $stmt->execute([$nama, $fungsi, $id]);

        // Update INCI names
        $db->prepare("DELETE FROM inci_mapping WHERE bahan_aktif_id = ?")->execute([$id]);
        self::saveInciNames($db, $id, $inciText);

        setFlash('success', 'Bahan aktif berhasil diperbarui.');
        redirect('/admin/ingredients');
    }

    public static function delete($id) {
        $db = getDB();
        
        // Cek apakah bahan aktif dipakai di kriteria_bahan
        $count = $db->prepare("SELECT COUNT(*) FROM kriteria_bahan WHERE bahan_aktif_id = ?");
        $count->execute([$id]);
        if ($count->fetchColumn() > 0) {
            setFlash('error', 'Bahan aktif tidak dapat dihapus karena masih digunakan sebagai kriteria tujuan.');
            redirect('/admin/ingredients');
            return;
        }

        $db->prepare("DELETE FROM bahan_aktif WHERE id = ?")->execute([$id]);
        setFlash('success', 'Bahan aktif berhasil dihapus.');
        redirect('/admin/ingredients');
    }

    /**
     * Simpan INCI names dari textarea (satu per baris)
     */
    private static function saveInciNames($db, $bahanId, $text) {
        if (empty($text)) return;
        
        $lines = preg_split('/[\n,]+/', $text);
        $stmt = $db->prepare("INSERT INTO inci_mapping (bahan_aktif_id, nama_inci) VALUES (?, ?)");
        
        foreach ($lines as $line) {
            $line = trim($line);
            if (!empty($line)) {
                $stmt->execute([$bahanId, $line]);
            }
        }
    }
}
