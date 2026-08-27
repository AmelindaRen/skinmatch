<?php
/**
 * ApiController
 * Endpoint JSON untuk dropdown dinamis di frontend
 */

class ApiController {

    /**
     * Ambil produk berdasarkan kategori dan brand (opsional)
     * GET /api/products?category_id=1&brand_id=1
     */
    public static function getProducts() {
        header('Content-Type: application/json');
        
        $db = getDB();
        
        $categoryId = $_GET['category_id'] ?? '';
        $brandId = $_GET['brand_id'] ?? '';
        $excludeIds = $_GET['exclude'] ?? ''; // comma-separated IDs to exclude
        
        $where = [];
        $params = [];
        
        if ($categoryId) {
            $where[] = "p.kategori_produk_id = ?";
            $params[] = $categoryId;
        }
        
        if ($brandId) {
            $where[] = "p.brand_id = ?";
            $params[] = $brandId;
        }
        
        if ($excludeIds) {
            $ids = array_filter(array_map('intval', explode(',', $excludeIds)));
            if (!empty($ids)) {
                $placeholders = implode(',', array_fill(0, count($ids), '?'));
                $where[] = "p.id NOT IN ($placeholders)";
                $params = array_merge($params, $ids);
            }
        }
        
        $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';
        
        $stmt = $db->prepare("
            SELECT p.id, p.nama_produk, b.nama_brand
            FROM produk p
            JOIN brands b ON b.id = p.brand_id
            $whereClause
            ORDER BY b.nama_brand, p.nama_produk
        ");
        $stmt->execute($params);
        
        echo json_encode($stmt->fetchAll());
    }
}
