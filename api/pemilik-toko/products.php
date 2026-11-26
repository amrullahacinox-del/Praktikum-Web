<?php
require __DIR__ . '/_common.php';
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    header('Allow: GET');
    jsonResponse(['success'=>false,'message'=>'Metode request tidak diizinkan.'],405);
}
try {
    $stmt = $pdo->query("SELECT p.product_id, p.product_code, p.product_name,
        c.category_name, u.unit_name, p.stock_qty, p.minimum_stock,
        p.monthly_sales, p.cost_price, p.selling_price, p.classification_status,
        p.created_at, p.updated_at
        FROM products p
        INNER JOIN categories c ON c.category_id = p.category_id
        INNER JOIN units u ON u.unit_id = p.unit_id
        WHERE p.deleted_at IS NULL
        ORDER BY p.product_code ASC, p.product_id ASC");
    $products = $stmt->fetchAll();
    foreach ($products as &$p) {
        foreach (['product_id','stock_qty','minimum_stock','monthly_sales'] as $k) $p[$k]=(int)$p[$k];
        $p['cost_price'] = $p['cost_price'] !== null ? (float)$p['cost_price'] : null;
        $p['selling_price'] = (float)$p['selling_price'];
    }
    unset($p);
    jsonResponse(['success'=>true,'message'=>'Katalog berhasil dimuat dari MySQL.','data'=>['products'=>$products,'total'=>count($products)]]);
} catch (PDOException $e) {
    error_log('[OWNER PRODUCTS API] '.$e->getMessage());
    jsonResponse(['success'=>false,'message'=>'Gagal memuat katalog barang.'],500);
}
