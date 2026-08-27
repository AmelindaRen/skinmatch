<?php
/**
 * ProductController
 * CRUD untuk data produk skincare + komposisi bahan
 */

class ProductController {

    public static function index() {
        // Anti-cache headers
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        
        $db = getDB();
        
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 10;
        $offset = ($page - 1) * $perPage;
        
        // Filter
        $brandFilter = $_GET['brand'] ?? '';
        $categoryFilter = $_GET['category'] ?? '';
        $search = trim($_GET['search'] ?? '');
        
        $where = [];
        $params = [];
        
        if ($brandFilter) {
            $where[] = "p.brand_id = ?";
            $params[] = $brandFilter;
        }
        if ($categoryFilter) {
            $where[] = "p.kategori_produk_id = ?";
            $params[] = $categoryFilter;
        }
        if ($search) {
            $where[] = "p.nama_produk LIKE ?";
            $params[] = "%$search%";
        }
        
        $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';
        
        $total = $db->prepare("SELECT COUNT(*) FROM produk p $whereClause");
        $total->execute($params);
        $total = $total->fetchColumn();
        $totalPages = max(1, ceil($total / $perPage));
        
        $countParams = $params; // simpan params tanpa limit/offset
        $params[] = $perPage;
        $params[] = $offset;
        
        $stmt = $db->prepare("
            SELECT p.*, b.nama_brand, kp.nama_kategori
            FROM produk p
            JOIN brands b ON b.id = p.brand_id
            JOIN kategori_produk kp ON kp.id = p.kategori_produk_id
            $whereClause
            ORDER BY p.id DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute($params);
        $products = $stmt->fetchAll();
        
        // Ambil komposisi singkat untuk setiap produk
        foreach ($products as &$prod) {
            $comp = $db->prepare("
                SELECT nama_bahan_label FROM produk_komposisi 
                WHERE produk_id = ? ORDER BY posisi_urutan ASC LIMIT 5
            ");
            $comp->execute([$prod['id']]);
            $prod['komposisi_preview'] = $comp->fetchAll(PDO::FETCH_COLUMN);
        }
        unset($prod);
        
        $brands = $db->query("SELECT * FROM brands ORDER BY nama_brand")->fetchAll();
        $categories = $db->query("SELECT * FROM kategori_produk ORDER BY id")->fetchAll();

        $pageTitle = 'Kelola Produk';
        ob_start();
        include __DIR__ . '/../views/admin/products/index.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/admin.php';
    }

    public static function create() {
        // Anti-cache headers
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        
        $db = getDB();
        $product = null;
        $komposisi = [];
        $brands = $db->query("SELECT * FROM brands ORDER BY nama_brand")->fetchAll();
        $categories = $db->query("SELECT * FROM kategori_produk ORDER BY id")->fetchAll();

        $pageTitle = 'Tambah Produk';
        ob_start();
        include __DIR__ . '/../views/admin/products/form.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/admin.php';
    }

    public static function store() {
        $db = getDB();
        
        $nama = trim($_POST['nama_produk'] ?? '');
        $brandId = intval($_POST['brand_id'] ?? 0);
        $categoryId = intval($_POST['kategori_produk_id'] ?? 0);
        $ingredients_text = trim($_POST['ingredients_text'] ?? '');
        
        if (empty($nama) || $brandId === 0 || $categoryId === 0) {
            setFlash('error', 'Nama produk, brand, dan kategori harus diisi.');
            redirect('/admin/products/create');
            return;
        }

        // Parse ingredients list
        $ingredientsList = self::parseIngredients($ingredients_text);
        $jumlahBahan = count($ingredientsList);

        // Simpan produk
        $stmt = $db->prepare("INSERT INTO produk (brand_id, kategori_produk_id, nama_produk, jumlah_bahan) VALUES (?, ?, ?, ?)");
        $stmt->execute([$brandId, $categoryId, $nama, $jumlahBahan]);
        $productId = $db->lastInsertId();

        // Simpan komposisi
        if ($jumlahBahan > 0) {
            self::saveComposition($db, $productId, $ingredientsList);
        }

        setFlash('success', 'Produk "' . $nama . '" (ID: ' . $productId . ') berhasil ditambahkan dengan ' . $jumlahBahan . ' bahan.');
        redirect('/admin/products');
    }

    public static function edit($id) {
        // Anti-cache headers
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        
        $db = getDB();
        $id = intval($id);
        
        $product = $db->prepare("SELECT * FROM produk WHERE id = ?");
        $product->execute([$id]);
        $product = $product->fetch();

        if (!$product) {
            setFlash('error', 'Produk tidak ditemukan.');
            redirect('/admin/products');
            return;
        }

        // Ambil komposisi
        $komposisi = $db->prepare("
            SELECT pk.*, ba.nama_populer 
            FROM produk_komposisi pk
            LEFT JOIN bahan_aktif ba ON ba.id = pk.bahan_aktif_id
            WHERE pk.produk_id = ? 
            ORDER BY pk.posisi_urutan ASC
        ");
        $komposisi->execute([$id]);
        $komposisi = $komposisi->fetchAll();

        $brands = $db->query("SELECT * FROM brands ORDER BY nama_brand")->fetchAll();
        $categories = $db->query("SELECT * FROM kategori_produk ORDER BY id")->fetchAll();

        $pageTitle = 'Edit Produk (ID: ' . $id . ')';
        ob_start();
        include __DIR__ . '/../views/admin/products/form.php';
        $content = ob_get_clean();
        include __DIR__ . '/../views/layouts/admin.php';
    }

    public static function update($id) {
        $db = getDB();
        $id = intval($id);
        
        $nama = trim($_POST['nama_produk'] ?? '');
        $brandId = intval($_POST['brand_id'] ?? 0);
        $categoryId = intval($_POST['kategori_produk_id'] ?? 0);
        $ingredients_text = trim($_POST['ingredients_text'] ?? '');
        
        if (empty($nama) || $brandId === 0 || $categoryId === 0) {
            setFlash('error', 'Nama produk, brand, dan kategori harus diisi.');
            redirect('/admin/products/edit/' . $id);
            return;
        }

        $ingredientsList = self::parseIngredients($ingredients_text);
        $jumlahBahan = count($ingredientsList);

        // Update produk — hanya yang id-nya cocok
        $stmt = $db->prepare("UPDATE produk SET brand_id = ?, kategori_produk_id = ?, nama_produk = ?, jumlah_bahan = ? WHERE id = ? LIMIT 1");
        $stmt->execute([$brandId, $categoryId, $nama, $jumlahBahan, $id]);

        // Hapus komposisi lama & simpan baru
        $db->prepare("DELETE FROM produk_komposisi WHERE produk_id = ?")->execute([$id]);
        if ($jumlahBahan > 0) {
            self::saveComposition($db, $id, $ingredientsList);
        }

        setFlash('success', 'Produk ID ' . $id . ' berhasil diperbarui.');
        redirect('/admin/products');
    }

    public static function delete($id) {
        $db = getDB();
        $id = intval($id);
        $db->prepare("DELETE FROM produk WHERE id = ? LIMIT 1")->execute([$id]);
        setFlash('success', 'Produk berhasil dihapus.');
        redirect('/admin/products');
    }

    /**
     * Parse ingredients text menjadi array
     */
    private static function parseIngredients($text) {
        if (empty($text)) return [];
        
        // Ganti non-breaking space (NBSP) dengan regular space
        $text = str_replace("\xC2\xA0", ' ', $text);
        
        $items = preg_split('/,\s*/', $text);
        $result = [];
        foreach ($items as $item) {
            $item = trim($item);
            $item = trim($item, "\xC2\xA0"); // ekstra proteksi
            $item = rtrim($item, '.');
            if (!empty($item)) {
                $result[] = $item;
            }
        }
        return $result;
    }

    /**
     * Simpan komposisi bahan ke database
     */
    private static function saveComposition($db, $productId, $ingredientsList) {
        $inciMap = $db->query("
            SELECT im.nama_inci, im.bahan_aktif_id 
            FROM inci_mapping im
        ")->fetchAll();

        $stmtInsert = $db->prepare("
            INSERT INTO produk_komposisi (produk_id, bahan_aktif_id, nama_bahan_label, posisi_urutan)
            VALUES (?, ?, ?, ?)
        ");

        foreach ($ingredientsList as $pos => $namaLabel) {
            $bahanAktifId = null;
            foreach ($inciMap as $inci) {
                if (strcasecmp(trim($inci['nama_inci']), trim($namaLabel)) === 0) {
                    $bahanAktifId = $inci['bahan_aktif_id'];
                    break;
                }
            }
            $stmtInsert->execute([$productId, $bahanAktifId, $namaLabel, $pos + 1]);
        }
    }
}
