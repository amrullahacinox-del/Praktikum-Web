<?php

declare(strict_types=1);

// =============================================
// CAHAYA ILMU - API PEMERIKSAAN SESSION
// TAHAP 5.4.1
// =============================================

$pdo = require __DIR__ . '/../../config/bootstrap.php';

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');

    jsonResponse([
        'success' => false,
        'message' => 'Metode request tidak diizinkan.'
    ], 405);
}

// 1. Periksa keberadaan session
if (empty($_SESSION['user_id'])) {
    jsonResponse([
        'success' => false,
        'authenticated' => false,
        'message' => 'Sesi login tidak ditemukan.'
    ], 401);
}

try {

    // 2. Ambil data pengguna terbaru dari MySQL
    $stmt = $pdo->prepare(
        'SELECT
            user_id,
            fullname,
            username,
            role,
            status
         FROM users
         WHERE user_id = :user_id
         LIMIT 1'
    );

    $stmt->execute([
        'user_id' => (int) $_SESSION['user_id']
    ]);

    $user = $stmt->fetch();

    // 3. Validasi status akun
    if (
        !$user ||
        $user['status'] !== 'approved' ||
        empty($user['role'])
    ) {

        $_SESSION = [];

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

        session_destroy();

        jsonResponse([
            'success' => false,
            'authenticated' => false,
            'message' => 'Akun tidak aktif atau tidak lagi memiliki izin akses.'
        ], 401);
    }

    // 4. Validasi role
    $allowedRoles = [
        'admin',
        'staff-gudang',
        'pemilik-toko'
    ];

    $effectiveRole = (string) $user['role'];

    if (!in_array($effectiveRole, $allowedRoles, true)) {

        $_SESSION = [];

        session_destroy();

        jsonResponse([
            'success' => false,
            'authenticated' => false,
            'message' => 'Role akun tidak valid.'
        ], 401);
    }

    // 5. Sinkronisasi data session
    $_SESSION['username'] = (string) $user['username'];
    $_SESSION['fullname'] = (string) $user['fullname'];
    $_SESSION['role'] = $effectiveRole;

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    // 6. Response session aktif
    jsonResponse([
        'success' => true,
        'authenticated' => true,

        'data' => [
            'user_id' => (int) $user['user_id'],
            'fullname' => (string) $user['fullname'],
            'username' => (string) $user['username'],
            'role' => $effectiveRole,
            'status' => (string) $user['status']
        ],

        'csrf_token' => $_SESSION['csrf_token']
    ]);

} catch (PDOException $e) {

    error_log('[CAHAYA ILMU SESSION] ' . $e->getMessage());

    jsonResponse([
        'success' => false,
        'authenticated' => false,
        'message' => 'Tidak dapat memeriksa sesi pada server.'
    ], 500);
}
