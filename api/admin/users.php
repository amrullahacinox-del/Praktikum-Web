<?php
/*
 * PENCEGAHAN SQL INJECTION:
 * Nilai yang berasal dari pengguna dikirim sebagai parameter PDO melalui
 * prepare() dan execute(). Jangan menggabungkan input pengguna langsung
 * ke dalam string query SQL.
 */

// CAHAYA ILMU - API MANAJEMEN PENGGUNA ADMIN
// Tahap 5.5.2 - Integrasi Manajemen Pengguna dengan MySQL

$pdo = require __DIR__ . '/../../config/bootstrap.php';

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');

// Hanya Admin yang boleh mengakses API ini.
$adminId = (int) ($_SESSION['user_id'] ?? 0);
$sessionRole = strtolower(trim((string) ($_SESSION['role'] ?? '')));

if ($adminId < 1) {
    jsonResponse([
        'success' => false,
        'message' => 'Sesi login tidak ditemukan. Silakan login kembali.'
    ], 401);
}

if ($sessionRole !== 'admin') {
    jsonResponse([
        'success' => false,
        'message' => 'Anda tidak memiliki hak akses Admin.'
    ], 403);
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
$allowedRoles = ['staff-gudang', 'pemilik-toko'];

try {
    // GET: mengambil seluruh akun dari database.
    if ($method === 'GET') {
        $stmt = $pdo->query(
            "SELECT
                user_id,
                fullname,
                username,
                role,
                requested_role,
                status,
                rejection_reason,
                registered_at,
                reviewed_at,
                last_login_at
             FROM users
             ORDER BY
                CASE status
                    WHEN 'pending' THEN 0
                    WHEN 'approved' THEN 1
                    WHEN 'inactive' THEN 2
                    WHEN 'rejected' THEN 3
                    ELSE 4
                END,
                registered_at DESC,
                user_id DESC"
        );

        $users = $stmt->fetchAll();

        foreach ($users as &$user) {
            $user['user_id'] = (int) $user['user_id'];
        }
        unset($user);

        $pendingCount = 0;
        foreach ($users as $user) {
            if ($user['status'] === 'pending') {
                $pendingCount++;
            }
        }

        jsonResponse([
            'success' => true,
            'message' => 'Data pengguna berhasil dimuat.',
            'data' => [
                'users' => $users,
                'pending_count' => $pendingCount,
                'csrf_token' => $_SESSION['csrf_token']
            ]
        ]);
    }

    // Semua perubahan data harus melalui POST dan token CSRF.
    if ($method !== 'POST') {
        header('Allow: GET, POST');
        jsonResponse([
            'success' => false,
            'message' => 'Metode request tidak diizinkan.'
        ], 405);
    }

    $data = getJsonInput();
    $csrfToken = (string) (
        $_SERVER['HTTP_X_CSRF_TOKEN'] ??
        $data['csrf_token'] ??
        ''
    );

    if (
        $csrfToken === '' ||
        !hash_equals((string) $_SESSION['csrf_token'], $csrfToken)
    ) {
        jsonResponse([
            'success' => false,
            'message' => 'Token keamanan tidak valid. Muat ulang halaman Admin.'
        ], 419);
    }

    $action = strtolower(trim((string) ($data['action'] ?? '')));
    $userId = (int) ($data['user_id'] ?? 0);

    // 1. Menyetujui pendaftaran dan menetapkan role efektif.
    if ($action === 'approve') {
        $role = strtolower(trim((string) ($data['role'] ?? '')));

        if ($userId < 1 || !in_array($role, $allowedRoles, true)) {
            jsonResponse([
                'success' => false,
                'message' => 'Data persetujuan tidak lengkap atau role tidak valid.'
            ], 422);
        }

        $stmt = $pdo->prepare(
            "UPDATE users
             SET role = :role,
                 status = 'approved',
                 rejection_reason = NULL,
                 reviewed_by = :reviewed_by,
                 reviewed_at = CURRENT_TIMESTAMP
             WHERE user_id = :user_id
               AND status = 'pending'
               AND username <> 'admin'"
        );

        $stmt->execute([
            'role' => $role,
            'reviewed_by' => $adminId,
            'user_id' => $userId
        ]);

        if ($stmt->rowCount() !== 1) {
            jsonResponse([
                'success' => false,
                'message' => 'Akun tidak ditemukan atau sudah diproses sebelumnya.'
            ], 409);
        }

        jsonResponse([
            'success' => true,
            'message' => 'Pendaftaran berhasil disetujui dan role telah ditetapkan.'
        ]);
    }

    // 2. Menolak pendaftaran.
    if ($action === 'reject') {
        $reason = trim((string) ($data['reason'] ?? ''));

        if ($userId < 1 || $reason === '') {
            jsonResponse([
                'success' => false,
                'message' => 'ID pengguna dan alasan penolakan wajib diisi.'
            ], 422);
        }

        $reason = function_exists('mb_substr')
            ? mb_substr($reason, 0, 500, 'UTF-8')
            : substr($reason, 0, 500);

        $stmt = $pdo->prepare(
            "UPDATE users
             SET role = NULL,
                 status = 'rejected',
                 rejection_reason = :reason,
                 reviewed_by = :reviewed_by,
                 reviewed_at = CURRENT_TIMESTAMP
             WHERE user_id = :user_id
               AND status = 'pending'
               AND username <> 'admin'"
        );

        $stmt->execute([
            'reason' => $reason,
            'reviewed_by' => $adminId,
            'user_id' => $userId
        ]);

        if ($stmt->rowCount() !== 1) {
            jsonResponse([
                'success' => false,
                'message' => 'Akun tidak ditemukan atau sudah diproses sebelumnya.'
            ], 409);
        }

        jsonResponse([
            'success' => true,
            'message' => 'Pendaftaran berhasil ditolak.'
        ]);
    }

    // 3. Mengaktifkan atau menonaktifkan akun yang sudah disetujui.
    if ($action === 'set-status') {
        $status = strtolower(trim((string) ($data['status'] ?? '')));

        if ($userId < 1 || !in_array($status, ['approved', 'inactive'], true)) {
            jsonResponse([
                'success' => false,
                'message' => 'Status akun tidak valid.'
            ], 422);
        }

        $stmt = $pdo->prepare(
            "UPDATE users
             SET status = :status
             WHERE user_id = :user_id
               AND status IN ('approved', 'inactive')
               AND role IN ('staff-gudang', 'pemilik-toko')"
        );

        $stmt->execute([
            'status' => $status,
            'user_id' => $userId
        ]);

        if ($stmt->rowCount() !== 1) {
            jsonResponse([
                'success' => false,
                'message' => 'Status akun tidak berubah. Periksa kembali data pengguna.'
            ], 409);
        }

        jsonResponse([
            'success' => true,
            'message' => $status === 'approved'
                ? 'Akun berhasil diaktifkan.'
                : 'Akun berhasil dinonaktifkan.'
        ]);
    }

    // 4. Mengubah role akun yang telah disetujui.
    if ($action === 'update-role') {
        $role = strtolower(trim((string) ($data['role'] ?? '')));

        if ($userId < 1 || !in_array($role, $allowedRoles, true)) {
            jsonResponse([
                'success' => false,
                'message' => 'Data perubahan role tidak valid.'
            ], 422);
        }

        $stmt = $pdo->prepare(
            "UPDATE users
             SET role = :role
             WHERE user_id = :user_id
               AND status IN ('approved', 'inactive')
               AND username <> 'admin'"
        );

        $stmt->execute([
            'role' => $role,
            'user_id' => $userId
        ]);

        if ($stmt->rowCount() !== 1) {
            jsonResponse([
                'success' => false,
                'message' => 'Role tidak dapat diubah. Periksa kembali akun tersebut.'
            ], 409);
        }

        jsonResponse([
            'success' => true,
            'message' => 'Role pengguna berhasil diperbarui.'
        ]);
    }

    // 5. Membuat akun aktif langsung dari panel Admin.
    if ($action === 'create') {
        $fullname = trim((string) ($data['fullname'] ?? ''));
        $username = strtolower(trim((string) ($data['username'] ?? '')));
        $password = (string) ($data['password'] ?? '');
        $role = strtolower(trim((string) ($data['role'] ?? '')));

        if (strlen($fullname) < 3) {
            jsonResponse([
                'success' => false,
                'message' => 'Nama lengkap minimal 3 karakter.'
            ], 422);
        }

        if (!preg_match('/^[a-z0-9._-]{4,30}$/', $username)) {
            jsonResponse([
                'success' => false,
                'message' => 'Username harus 4–30 karakter dan hanya boleh berisi huruf kecil, angka, titik, garis bawah, atau tanda hubung.'
            ], 422);
        }

        if (
            strlen($password) < 6 ||
            !preg_match('/[a-zA-Z]/', $password) ||
            !preg_match('/[0-9]/', $password)
        ) {
            jsonResponse([
                'success' => false,
                'message' => 'Password minimal 6 karakter dan harus mengandung huruf serta angka.'
            ], 422);
        }

        if (!in_array($role, $allowedRoles, true)) {
            jsonResponse([
                'success' => false,
                'message' => 'Role pengguna tidak valid.'
            ], 422);
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            "INSERT INTO users (
                fullname, username, password_hash, role,
                requested_role, status, reviewed_by, reviewed_at
             ) VALUES (
                :fullname, :username, :password_hash, :role,
                :requested_role, 'approved', :reviewed_by, CURRENT_TIMESTAMP
             )"
        );

        $stmt->execute([
            'fullname' => $fullname,
            'username' => $username,
            'password_hash' => $hash,
            'role' => $role,
            'requested_role' => $role,
            'reviewed_by' => $adminId
        ]);

        jsonResponse([
            'success' => true,
            'message' => 'Pengguna berhasil ditambahkan.',
            'data' => [
                'user_id' => (int) $pdo->lastInsertId()
            ]
        ], 201);
    }

    jsonResponse([
        'success' => false,
        'message' => 'Aksi manajemen pengguna tidak dikenali.'
    ], 400);

} catch (PDOException $e) {
    error_log('[CAHAYA ILMU USERS API] ' . $e->getMessage());

    if ($e->getCode() === '23000') {
        jsonResponse([
            'success' => false,
            'message' => 'Username sudah digunakan.'
        ], 409);
    }

    jsonResponse([
        'success' => false,
        'message' => 'Terjadi kesalahan database saat memproses pengguna.'
    ], 500);

} catch (Throwable $e) {
    error_log('[CAHAYA ILMU USERS API] ' . $e->getMessage());

    jsonResponse([
        'success' => false,
        'message' => 'Terjadi kesalahan internal pada server.'
    ], 500);
}
