<?php
/*
 * PENCEGAHAN SQL INJECTION:
 * Nilai yang berasal dari pengguna dikirim sebagai parameter PDO melalui
 * prepare() dan execute(). Jangan menggabungkan input pengguna langsung
 * ke dalam string query SQL.
 */

// =============================================
// CAHAYA ILMU - API PENGATURAN ADMIN
// Mengelola profil Admin dan perubahan password.
// Informasi toko bersifat tetap dan tidak disimpan di store_settings.
// =============================================

$pdo = require __DIR__ . '/../../config/bootstrap.php';

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');

// Pastikan request berasal dari session Administrator.
$userId = (int) ($_SESSION['user_id'] ?? 0);
$userRole = (string) ($_SESSION['role'] ?? '');

if ($userId < 1 || $userRole !== 'admin') {
    jsonResponse([
        'success' => false,
        'message' => 'Akses API hanya untuk Administrator.'
    ], 403);
}

// Token CSRF dibuat jika belum tersedia pada session.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));

try {
    // =========================================
    // READ: AMBIL PROFIL ADMIN
    // =========================================
    $userQuery = $pdo->prepare(
        'SELECT user_id, fullname, username, role, status, registered_at
         FROM users
         WHERE user_id = :user_id
         LIMIT 1'
    );

    $userQuery->execute([
        'user_id' => $userId
    ]);

    $user = $userQuery->fetch(PDO::FETCH_ASSOC);

    if (
        !$user ||
        $user['status'] !== 'approved' ||
        $user['role'] !== 'admin'
    ) {
        jsonResponse([
            'success' => false,
            'message' => 'Akun tidak aktif atau hak akses sudah berubah.'
        ], 403);
    }

    if ($method === 'GET') {
        jsonResponse([
            'success' => true,
            'message' => 'Profil Administrator berhasil dimuat.',
            'data' => [
                'user' => [
                    'user_id' => (int) $user['user_id'],
                    'fullname' => (string) $user['fullname'],
                    'username' => (string) $user['username'],
                    'role' => (string) $user['role'],
                    'status' => (string) $user['status'],
                    'registered_at' => (string) $user['registered_at']
                ],
                // Informasi toko dibuat tetap agar konsisten pada ketiga role.
                'store' => [
                    'store_name' => 'Toko Alat Tulis Cahaya Ilmu',
                    'operational_address' => 'Jl. Pendidikan Raya No. 45, Kompleks Ruko Sentra',
                    'phone' => '085233664019',
                    'whatsapp' => '085233664019',
                    'operating_hours' => 'Senin - Sabtu, 08.00 - 21.00 WIB'
                ],
                'csrf_token' => $_SESSION['csrf_token']
            ],
            'csrf_token' => $_SESSION['csrf_token']
        ]);
    }

    // Perubahan data hanya diperbolehkan melalui POST.
    if ($method !== 'POST') {
        header('Allow: GET, POST');

        jsonResponse([
            'success' => false,
            'message' => 'Metode request tidak diizinkan.'
        ], 405);
    }

    // =========================================
    // VALIDASI TOKEN CSRF
    // =========================================
    $data = getJsonInput();

    $providedToken = (string) (
        $_SERVER['HTTP_X_CSRF_TOKEN'] ??
        $data['csrf_token'] ??
        ''
    );

    if (
        $providedToken === '' ||
        empty($_SESSION['csrf_token']) ||
        !hash_equals((string) $_SESSION['csrf_token'], $providedToken)
    ) {
        jsonResponse([
            'success' => false,
            'message' => 'Token keamanan tidak valid. Muat ulang halaman.'
        ], 419);
    }

    // =========================================
    // UPDATE: UBAH PASSWORD ADMIN
    // =========================================
    if (($data['action'] ?? '') !== 'change_password') {
        jsonResponse([
            'success' => false,
            'message' => 'Aksi pengaturan tidak dikenali.'
        ], 422);
    }

    $newPassword = (string) ($data['new_password'] ?? '');
    $confirmPassword = (string) ($data['confirm_password'] ?? '');

    if ($newPassword === '' || $confirmPassword === '') {
        jsonResponse([
            'success' => false,
            'message' => 'Password baru dan konfirmasi wajib diisi.'
        ], 422);
    }

    if (
        strlen($newPassword) < 6 ||
        !preg_match('/[A-Za-z]/', $newPassword) ||
        !preg_match('/[0-9]/', $newPassword)
    ) {
        jsonResponse([
            'success' => false,
            'message' => 'Password minimal 6 karakter dan harus mengandung huruf serta angka.'
        ], 422);
    }

    if (!hash_equals($newPassword, $confirmPassword)) {
        jsonResponse([
            'success' => false,
            'message' => 'Konfirmasi password tidak cocok.'
        ], 422);
    }

    // Cegah pengguna menggunakan password yang sama dengan password tersimpan.
    $oldPasswordQuery = $pdo->prepare(
        'SELECT password_hash
         FROM users
         WHERE user_id = :user_id
         LIMIT 1'
    );

    $oldPasswordQuery->execute([
        'user_id' => $userId
    ]);

    $oldPasswordHash = (string) ($oldPasswordQuery->fetchColumn() ?: '');

    if (
        $oldPasswordHash !== '' &&
        password_verify($newPassword, $oldPasswordHash)
    ) {
        jsonResponse([
            'success' => false,
            'message' => 'Password baru harus berbeda dari password sebelumnya.'
        ], 422);
    }

    // Simpan password dalam bentuk hash, bukan teks biasa.
    $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);

    $updatePassword = $pdo->prepare(
        'UPDATE users
         SET password_hash = :password_hash
         WHERE user_id = :user_id'
    );

    $updatePassword->execute([
        'password_hash' => $newPasswordHash,
        'user_id' => $userId
    ]);

    // Regenerasi session ID dan token CSRF setelah perubahan password.
    session_regenerate_id(true);
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    jsonResponse([
        'success' => true,
        'message' => 'Password Administrator berhasil diperbarui.',
        'csrf_token' => $_SESSION['csrf_token']
    ]);

} catch (PDOException $e) {
    error_log('[CAHAYA ILMU ADMIN SETTINGS API] ' . $e->getMessage());

    jsonResponse([
        'success' => false,
        'message' => 'Terjadi kesalahan database saat memproses pengaturan.'
    ], 500);

} catch (Throwable $e) {
    error_log('[CAHAYA ILMU ADMIN SETTINGS API] ' . $e->getMessage());

    jsonResponse([
        'success' => false,
        'message' => 'Terjadi kesalahan internal pada server.'
    ], 500);
}
