<?php

declare(strict_types=1);

// =============================================
// CAHAYA ILMU - API LOGOUT
// TAHAP 5.4.1
// =============================================

require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../includes/helpers.php';

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');

    jsonResponse([
        'success' => false,
        'message' => 'Metode request tidak diizinkan.'
    ], 405);
}

// 1. Periksa apakah session masih aktif
if (empty($_SESSION['user_id'])) {
    jsonResponse([
        'success' => true,
        'message' => 'Sesi sudah berakhir.'
    ]);
}

// 2. Validasi CSRF Token
$data = getJsonInput();

$providedToken = (string) (
    $_SERVER['HTTP_X_CSRF_TOKEN']
    ?? $data['csrf_token']
    ?? ''
);

$sessionToken = (string) ($_SESSION['csrf_token'] ?? '');

if (
    $sessionToken === '' ||
    $providedToken === '' ||
    !hash_equals($sessionToken, $providedToken)
) {
    jsonResponse([
        'success' => false,
        'message' => 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.'
    ], 419);
}

// 3. Hapus seluruh data session
$_SESSION = [];

// 4. Hapus cookie session browser
if (ini_get('session.use_cookies')) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// 5. Hancurkan session
session_destroy();

// 6. Response logout
jsonResponse([
    'success' => true,
    'message' => 'Logout berhasil.'
]);
