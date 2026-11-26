<?php
require __DIR__ . '/_common.php';
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    header('Allow: GET');
    jsonResponse(['success' => false, 'message' => 'Metode request tidak diizinkan.'], 405);
}
try {
    $summary = $pdo->query("SELECT
        COUNT(*) AS total_products,
        COALESCE(SUM(stock_qty), 0) AS total_stock,
        SUM(classification_status = 'aman') AS aman,
        SUM(classification_status = 'menipis') AS menipis,
        SUM(classification_status = 'kritis') AS kritis,
        SUM(classification_status = 'perlu_klasifikasi') AS perlu_klasifikasi
        FROM products WHERE deleted_at IS NULL")->fetch();

    $stmt = $pdo->query("SELECT p.product_id, p.product_code, p.product_name,
        c.category_name, u.unit_name, p.stock_qty, p.minimum_stock,
        p.monthly_sales, p.classification_status,
        (p.stock_qty / NULLIF(p.minimum_stock, 0)) AS stock_ratio
        FROM products p
        INNER JOIN categories c ON c.category_id = p.category_id
        INNER JOIN units u ON u.unit_id = p.unit_id
        WHERE p.deleted_at IS NULL
          AND p.classification_status IN ('menipis','kritis')
        ORDER BY stock_ratio ASC, p.product_code ASC LIMIT 12");
    $priority = $stmt->fetchAll();
    foreach ($priority as &$row) {
        foreach (['product_id','stock_qty','minimum_stock','monthly_sales'] as $key) $row[$key] = (int)$row[$key];
        $row['stock_ratio'] = $row['stock_ratio'] !== null ? (float)$row['stock_ratio'] : null;
    }
    unset($row);
    foreach (['total_products','total_stock','aman','menipis','kritis','perlu_klasifikasi'] as $key) $summary[$key] = (int)($summary[$key] ?? 0);

    jsonResponse(['success'=>true,'message'=>'Dashboard berhasil dimuat dari MySQL.','data'=>[
        'summary'=>$summary,'priority'=>$priority,'generated_at'=>date('Y-m-d H:i:s')
    ]]);
} catch (PDOException $e) {
    error_log('[OWNER DASHBOARD API] '.$e->getMessage());
    jsonResponse(['success'=>false,'message'=>'Gagal memuat ringkasan dashboard.'],500);
}
