<?php
// CAHAYA ILMU - API DASHBOARD ADMIN
$pdo = require __DIR__ . '/../../config/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

$userId = (int) ($_SESSION['user_id'] ?? 0);
if ($userId < 1 || (string) ($_SESSION['role'] ?? '') !== 'admin') {
    jsonResponse(['success' => false, 'message' => 'Akses hanya untuk Administrator.'], 403);
}
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    header('Allow: GET');
    jsonResponse(['success' => false, 'message' => 'Metode request tidak diizinkan.'], 405);
}
try {
    $users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $pending = $pdo->query("SELECT COUNT(*) FROM users WHERE status = 'pending'")->fetchColumn();
    $products = $pdo->query("SELECT COUNT(*) FROM products WHERE deleted_at IS NULL")->fetchColumn();
    $statusRows = $pdo->query("SELECT classification_status, COUNT(*) AS total FROM products WHERE deleted_at IS NULL GROUP BY classification_status")->fetchAll();
    $counts = ['aman' => 0, 'menipis' => 0, 'kritis' => 0, 'perlu_klasifikasi' => 0];
    foreach ($statusRows as $row) {
        $key = (string) $row['classification_status'];
        if (array_key_exists($key, $counts)) $counts[$key] = (int) $row['total'];
    }
    $priority = $pdo->query("SELECT p.product_id, p.product_code, p.product_name, c.category_name, u.unit_name, p.stock_qty, p.minimum_stock, p.classification_status FROM products p INNER JOIN categories c ON c.category_id=p.category_id INNER JOIN units u ON u.unit_id=p.unit_id WHERE p.deleted_at IS NULL AND p.classification_status IN ('kritis','menipis') ORDER BY CASE p.classification_status WHEN 'kritis' THEN 0 ELSE 1 END, (p.stock_qty / GREATEST(p.minimum_stock,1)) ASC, p.product_code ASC LIMIT 7")->fetchAll();
    $movements = $pdo->query("SELECT sm.movement_type, sm.quantity_change, sm.stock_before, sm.stock_after, sm.note, sm.created_at, p.product_code, p.product_name, u.fullname FROM stock_movements sm INNER JOIN products p ON p.product_id=sm.product_id LEFT JOIN users u ON u.user_id=sm.performed_by ORDER BY sm.created_at DESC, sm.movement_id DESC LIMIT 5")->fetchAll();
    $registrations = $pdo->query("SELECT fullname, username, requested_role, registered_at FROM users WHERE status='pending' ORDER BY registered_at DESC LIMIT 3")->fetchAll();
    jsonResponse(['success'=>true,'message'=>'Ringkasan dashboard berhasil dimuat dari MySQL.','data'=>[
        'summary'=>['total_users'=>(int)$users,'pending_users'=>(int)$pending,'total_products'=>(int)$products,'safe'=>$counts['aman'],'warning'=>$counts['menipis'],'critical'=>$counts['kritis'],'unclassified'=>$counts['perlu_klasifikasi']],
        'priority_products'=>$priority,
        'recent_movements'=>$movements,
        'pending_registrations'=>$registrations,
        'generated_at'=>date('Y-m-d H:i:s')
    ]]);
} catch (PDOException $e) {
    error_log('[CAHAYA ILMU ADMIN DASHBOARD] '.$e->getMessage());
    jsonResponse(['success'=>false,'message'=>'Gagal memuat ringkasan dashboard dari database.'],500);
}
