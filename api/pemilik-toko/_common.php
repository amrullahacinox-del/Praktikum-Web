<?php
// CAHAYA ILMU - PEMILIK TOKO API GUARD
$pdo = require __DIR__ . '/../../config/bootstrap.php';
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');

$userId = (int) ($_SESSION['user_id'] ?? 0);
if ($userId < 1 || (string) ($_SESSION['role'] ?? '') !== 'pemilik-toko') {
    jsonResponse(['success' => false, 'message' => 'Akses API hanya untuk Pemilik Toko.'], 403);
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
