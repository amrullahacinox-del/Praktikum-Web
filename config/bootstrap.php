<?php
declare(strict_types=1);

// =============================================
// CAHAYA ILMU - BACKEND BOOTSTRAP
// =============================================

// 1. Konfigurasi aplikasi
require_once __DIR__ . '/app.php';

// 2. Mengaktifkan PHP Session
require_once __DIR__ . '/session.php';

// 3. Memanggil helper
require_once dirname(__DIR__) . '/includes/helpers.php';

// 4. Koneksi database
try {

    $pdo = require __DIR__ . '/database.php';

} catch (Throwable $e) {

    error_log('[BOOTSTRAP] ' . $e->getMessage());

    jsonResponse([
        'success' => false,
        'message' => 'Koneksi database gagal.'
    ], 500);

}

// 5. Mengembalikan koneksi PDO
return $pdo;
