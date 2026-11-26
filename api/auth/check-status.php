<?php
// =============================================
// CAHAYA ILMU - API CEK STATUS PENDAFTARAN
// Sumber data: MySQL users
// =============================================

$pdo = require __DIR__ . '/../../config/bootstrap.php';

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');

if (strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? '')) !== 'POST') {
    header('Allow: POST');
    jsonResponse([
        'success' => false,
        'message' => 'Metode request tidak diizinkan.'
    ], 405);
}

$data = getJsonInput();
$username = strtolower(trim((string) ($data['username'] ?? '')));
$username = ltrim($username, '@');

if (strlen($username) < 4 || !preg_match('/^[a-z]+$/', $username)) {
    jsonResponse([
        'success' => false,
        'message' => 'Username tidak valid. Masukkan username yang digunakan saat mendaftar.'
    ], 422);
}

try {
    $stmt = $pdo->prepare(
        'SELECT
            user_id,
            fullname,
            username,
            requested_role,
            role,
            status,
            rejection_reason,
            registered_at
         FROM users
         WHERE username = :username
         LIMIT 1'
    );

    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        jsonResponse([
            'success' => false,
            'found' => false,
            'message' => 'Username tidak ditemukan dalam sistem.'
        ], 404);
    }

    $requestedRole = (string) ($user['requested_role'] ?: $user['role'] ?: '');

    jsonResponse([
        'success' => true,
        'found' => true,
        'message' => 'Status pendaftaran berhasil ditemukan.',
        'data' => [
            'fullname' => (string) $user['fullname'],
            'username' => (string) $user['username'],
            'requested_role' => $requestedRole,
            'status' => (string) $user['status'],
            'rejection_reason' => $user['rejection_reason'] !== null
                ? (string) $user['rejection_reason']
                : '',
            'registered_at' => (string) $user['registered_at'],
            'estimated_verification' => '1 x 24 Jam'
        ]
    ]);

} catch (PDOException $e) {
    error_log('[CAHAYA ILMU CHECK STATUS] ' . $e->getMessage());
    jsonResponse([
        'success' => false,
        'message' => 'Terjadi kesalahan saat memeriksa status pendaftaran.'
    ], 500);
}
