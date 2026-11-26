<?php
/*
 * PENCEGAHAN SQL INJECTION:
 * Nilai yang berasal dari pengguna dikirim sebagai parameter PDO melalui
 * prepare() dan execute(). Jangan menggabungkan input pengguna langsung
 * ke dalam string query SQL.
 */


// =============================================
// CAHAYA ILMU - API LOGIN
// TAHAP 5.4.1
// =============================================

// Memanggil konfigurasi backend
$pdo = require __DIR__ . '/../../config/bootstrap.php';

// Header keamanan dan cache
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');


// =============================================
// 1. VALIDASI METODE REQUEST
// =============================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Allow: POST');

    jsonResponse([
        'success' => false,
        'message' => 'Metode request tidak diizinkan.'
    ], 405);

}


// =============================================
// 2. MENGAMBIL DATA JSON
// =============================================

$data = getJsonInput();

$username = strtolower(trim((string) ($data['username'] ?? '')));
$password = (string) ($data['password'] ?? '');
$selectedRole = strtolower(trim((string) ($data['role'] ?? '')));


// =============================================
// 3. VALIDASI INPUT
// =============================================

if ($username === '' || $password === '' || $selectedRole === '') {

    jsonResponse([
        'success' => false,
        'message' => 'Username, password, dan role wajib diisi.'
    ], 422);

}


// =============================================
// 4. VALIDASI ROLE
// =============================================

$allowedRoles = [
    'admin',
    'staff-gudang',
    'pemilik-toko'
];

if (!in_array($selectedRole, $allowedRoles, true)) {

    jsonResponse([
        'success' => false,
        'message' => 'Pilihan role tidak valid.'
    ], 422);

}


// =============================================
// 5. PROSES AUTENTIKASI
// =============================================

try {

    // Mencari pengguna berdasarkan username
    $stmt = $pdo->prepare(
        'SELECT
            user_id,
            fullname,
            username,
            password_hash,
            role,
            requested_role,
            status,
            rejection_reason
         FROM users
         WHERE username = :username
         LIMIT 1'
    );

    $stmt->execute([
        'username' => $username
    ]);

    $user = $stmt->fetch();


    // =========================================
    // 6. VERIFIKASI PASSWORD
    // =========================================

    if (
        !$user ||
        !password_verify($password, (string) $user['password_hash'])
    ) {

        jsonResponse([
            'success' => false,
            'message' => 'Username atau password salah.'
        ], 401);

    }


    // =========================================
    // 7. PEMERIKSAAN STATUS AKUN
    // =========================================

    $accountStatus = (string) $user['status'];

    if ($accountStatus === 'pending') {

        jsonResponse([
            'success' => false,
            'message' => 'Akun masih menunggu persetujuan Admin.'
        ], 403);

    }

    if ($accountStatus === 'rejected') {

        $message = 'Pendaftaran akun ditolak oleh Admin.';

        if (!empty($user['rejection_reason'])) {
            $message .= ' Alasan: ' . $user['rejection_reason'];
        }

        jsonResponse([
            'success' => false,
            'message' => $message
        ], 403);

    }

    if ($accountStatus === 'inactive') {

        jsonResponse([
            'success' => false,
            'message' => 'Akun sedang dinonaktifkan oleh Admin.'
        ], 403);

    }

    if ($accountStatus !== 'approved') {

        jsonResponse([
            'success' => false,
            'message' => 'Status akun tidak dikenali. Hubungi Admin.'
        ], 403);

    }


    // =========================================
    // 8. PEMERIKSAAN ROLE EFEKTIF
    // =========================================

    $effectiveRole = (string) ($user['role'] ?? '');

    if (!in_array($effectiveRole, $allowedRoles, true)) {

        jsonResponse([
            'success' => false,
            'message' => 'Role akun belum ditetapkan dengan benar oleh Admin.'
        ], 403);

    }

    if ($effectiveRole !== $selectedRole) {

        jsonResponse([
            'success' => false,
            'message' => 'Role yang dipilih tidak sesuai dengan role akun yang disetujui Admin.'
        ], 403);

    }


    // =========================================
    // 9. MEMBUAT SESSION LOGIN
    // =========================================

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    session_regenerate_id(true);

    $_SESSION['user_id'] = (int) $user['user_id'];
    $_SESSION['username'] = (string) $user['username'];
    $_SESSION['fullname'] = (string) $user['fullname'];
    $_SESSION['role'] = $effectiveRole;
    $_SESSION['authenticated_at'] = time();

    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));


    // =========================================
    // 10. MEMPERBARUI LOGIN TERAKHIR
    // =========================================

    $updateLogin = $pdo->prepare(
        'UPDATE users
         SET last_login_at = CURRENT_TIMESTAMP
         WHERE user_id = :user_id'
    );

    $updateLogin->execute([
        'user_id' => (int) $user['user_id']
    ]);


    // =========================================
    // 11. RESPONSE LOGIN BERHASIL
    // =========================================

    jsonResponse([

        'success' => true,

        'message' => 'Login berhasil.',

        'data' => [
            'user_id' => (int) $user['user_id'],
            'fullname' => (string) $user['fullname'],
            'username' => (string) $user['username'],
            'role' => $effectiveRole,
            'status' => $accountStatus
        ],

        'csrf_token' => $_SESSION['csrf_token']

    ]);

} catch (PDOException $e) {

    error_log('[CAHAYA ILMU LOGIN] ' . $e->getMessage());

    jsonResponse([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server saat memproses login.'
    ], 500);

} catch (Throwable $e) {

    error_log('[CAHAYA ILMU LOGIN] ' . $e->getMessage());

    jsonResponse([
        'success' => false,
        'message' => 'Terjadi kesalahan internal pada server.'
    ], 500);

}
