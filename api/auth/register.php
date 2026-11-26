<?php
/*
 * PENCEGAHAN SQL INJECTION:
 * Nilai yang berasal dari pengguna dikirim sebagai parameter PDO melalui
 * prepare() dan execute(). Jangan menggabungkan input pengguna langsung
 * ke dalam string query SQL.
 */


// =============================================
// CAHAYA ILMU - API REGISTRASI
// TAHAP 5.3.2
// =============================================

// Memanggil konfigurasi backend
$pdo = require __DIR__ . '/../../config/bootstrap.php';


// =============================================
// 1. MEMERIKSA METODE REQUEST
// =============================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    jsonResponse([
        'success' => false,
        'message' => 'Metode request tidak diizinkan.'
    ], 405);

}


// =============================================
// 2. MENGAMBIL DATA JSON
// =============================================

$data = getJsonInput();

$fullname = trim($data['fullname'] ?? '');
$username = strtolower(trim($data['username'] ?? ''));
$password = (string) ($data['password'] ?? '');
$confirmPassword = (string) ($data['confirm_password'] ?? '');

// PERBAIKAN: Membaca requested_role sesuai payload JavaScript
$requestedRole = trim((string) ($data['requested_role'] ?? ''));


// =============================================
// 3. VALIDASI NAMA LENGKAP
// =============================================

if (strlen($fullname) < 3) {

    jsonResponse([
        'success' => false,
        'message' => 'Nama lengkap minimal 3 karakter.'
    ], 422);

}

if (!preg_match('/^[a-zA-Z\s]+$/', $fullname)) {

    jsonResponse([
        'success' => false,
        'message' => 'Nama lengkap hanya boleh mengandung huruf dan spasi.'
    ], 422);

}


// =============================================
// 4. VALIDASI USERNAME
// =============================================

if (strlen($username) < 4) {

    jsonResponse([
        'success' => false,
        'message' => 'Username minimal 4 karakter.'
    ], 422);

}

if (!preg_match('/^[a-z]+$/', $username)) {

    jsonResponse([
        'success' => false,
        'message' => 'Username hanya boleh mengandung huruf.'
    ], 422);

}

if ($username === 'admin') {

    jsonResponse([
        'success' => false,
        'message' => 'Username tersebut tidak dapat digunakan.'
    ], 409);

}


// =============================================
// 5. VALIDASI PASSWORD
// =============================================

if (strlen($password) < 6) {

    jsonResponse([
        'success' => false,
        'message' => 'Password minimal 6 karakter.'
    ], 422);

}

if (
    !preg_match('/[a-zA-Z]/', $password) ||
    !preg_match('/[0-9]/', $password)
) {

    jsonResponse([
        'success' => false,
        'message' => 'Password harus mengandung huruf dan angka.'
    ], 422);

}

if ($password !== $confirmPassword) {

    jsonResponse([
        'success' => false,
        'message' => 'Konfirmasi password tidak cocok.'
    ], 422);

}


// =============================================
// 6. VALIDASI ROLE
// =============================================

// Admin tidak boleh mendaftar melalui
// registrasi publik.

$allowedRoles = [
    'staff-gudang',
    'pemilik-toko'
];

if (!in_array($requestedRole, $allowedRoles, true)) {

    jsonResponse([
        'success' => false,
        'message' => 'Role pendaftaran tidak valid.'
    ], 422);

}


// =============================================
// 7. MEMERIKSA USERNAME DUPLIKAT
// =============================================

$checkUsername = $pdo->prepare(
    'SELECT user_id
     FROM users
     WHERE username = :username
     LIMIT 1'
);

$checkUsername->execute([
    'username' => $username
]);

if ($checkUsername->fetch()) {

    jsonResponse([
        'success' => false,
        'message' => 'Username sudah digunakan. Silakan pilih username lain.'
    ], 409);

}


// =============================================
// 8. MENGENKRIPSI PASSWORD
// =============================================

$passwordHash = password_hash(
    $password,
    PASSWORD_DEFAULT
);


// =============================================
// 9. MENYIMPAN DATA KE MYSQL
// =============================================

try {

    $query = "
        INSERT INTO users (
            fullname,
            username,
            password_hash,
            role,
            requested_role,
            status,
            registered_at
        ) VALUES (
            :fullname,
            :username,
            :password_hash,
            NULL,
            :requested_role,
            'pending',
            CURRENT_TIMESTAMP
        )
    ";

    $stmt = $pdo->prepare($query);

    $stmt->execute([

        'fullname' => $fullname,

        'username' => $username,

        'password_hash' => $passwordHash,

        'requested_role' => $requestedRole

    ]);


    // =========================================
    // 10. RESPONSE BERHASIL
    // =========================================

    jsonResponse([

        'success' => true,

        'message' => 'Pendaftaran berhasil. Akun menunggu persetujuan Admin.',

        'data' => [

            'user_id' => (int) $pdo->lastInsertId(),

            'fullname' => $fullname,

            'username' => $username,

            'requested_role' => $requestedRole,

            'status' => 'pending',

            'registered_at' => date('Y-m-d H:i:s'),

            'estimated_verification' => '1 x 24 Jam'

        ]

    ], 201);


} catch (PDOException $e) {

    // Menangani kemungkinan username duplikat
    // akibat dua pendaftaran bersamaan.

    if ($e->getCode() === '23000') {

        jsonResponse([
            'success' => false,
            'message' => 'Username sudah digunakan.'
        ], 409);

    }

    error_log($e->getMessage());

    jsonResponse([
        'success' => false,
        'message' => 'Terjadi kesalahan saat menyimpan pendaftaran.'
    ], 500);

}
