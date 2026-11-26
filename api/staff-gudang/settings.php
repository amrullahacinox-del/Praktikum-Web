<?php
/*
 * PENCEGAHAN SQL INJECTION:
 * Nilai yang berasal dari pengguna dikirim sebagai parameter PDO melalui
 * prepare() dan execute(). Jangan menggabungkan input pengguna langsung
 * ke dalam string query SQL.
 */

// =============================================
// CAHAYA ILMU - API PENGATURAN STAFF GUDANG
// Membaca profil dan mengubah password Staff Gudang.
// Informasi toko ditampilkan langsung dari HTML.
// =============================================

$pdo = require __DIR__ . '/../../config/bootstrap.php';

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');

// Pastikan session milik Staff Gudang.
$userId = (int) ($_SESSION['user_id'] ?? 0);
$userRole = (string) ($_SESSION['role'] ?? '');

if ($userId < 1 || $userRole !== 'staff-gudang') {
    jsonResponse([
        'success' => false,
        'message' => 'Akses API hanya untuk Staff Gudang.'
    ], 403);
}

// Siapkan token CSRF untuk request perubahan password.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));

try {
    // =========================================
    // READ: AMBIL PROFIL STAFF GUDANG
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
        $user['role'] !== 'staff-gudang'
    ) {
        jsonResponse([
            'success' => false,
            'message' => 'Akun tidak aktif atau hak akses sudah berubah.'
        ], 403);
    }

    if ($method === 'GET') {
        jsonResponse([
            'success' => true,
            'message' => 'Profil Staff Gudang berhasil dimuat.',
            'data' => [
                'user' => [
                    'user_id' => (int) $user['user_id'],
                    'fullname' => (string) $user['fullname'],
                    'username' => (string) $user['username'],
                    'role' => (string) $user['role'],
                    'status' => (string) $user['status'],
                    'registered_at' => (string) $user['registered_at']
                ],
                'csrf_token' => $_SESSION['csrf_token']
            ],
            'csrf_token' => $_SESSION['csrf_token']
        ]);
    }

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
    // UPDATE: UBAH PASSWORD STAFF GUDANG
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

    // Password baru tidak boleh sama dengan password yang sedang tersimpan.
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

    // Simpan password baru menggunakan password_hash().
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

    // Perbarui session ID dan token CSRF setelah password berubah.
    session_regenerate_id(true);
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    jsonResponse([
        'success' => true,
        'message' => 'Password Staff Gudang berhasil diperbarui.',
        'csrf_token' => $_SESSION['csrf_token']
    ]);

} catch (PDOException $e) {
    error_log('[CAHAYA ILMU STAFF SETTINGS API] ' . $e->getMessage());

    jsonResponse([
        'success' => false,
        'message' => 'Terjadi kesalahan database saat memproses pengaturan.'
    ], 500);

} catch (Throwable $e) {
    error_log('[CAHAYA ILMU STAFF SETTINGS API] ' . $e->getMessage());

    jsonResponse([
        'success' => false,
        'message' => 'Terjadi kesalahan internal pada server.'
    ], 500);
}
