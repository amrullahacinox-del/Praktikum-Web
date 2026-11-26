<?php

// =============================================
// CAHAYA ILMU - AUTHENTICATION & AUTHORIZATION
// TAHAP 5.5.1
// =============================================

require_once __DIR__ . '/../config/bootstrap.php';

function requireLogin(): void
{
    if (
        !isset($_SESSION['user_id']) ||
        !isset($_SESSION['username']) ||
        !isset($_SESSION['role'])
    ) {
        redirect('auth/login.html');
    }
}

function requireRole(string $requiredRole): void
{
    requireLogin();

    $currentRole = (string) $_SESSION['role'];

    if ($currentRole !== $requiredRole) {
        http_response_code(403);
        exit('403 Forbidden: Anda tidak memiliki hak akses untuk halaman ini.');
    }
}

function requireAnyRole(array $allowedRoles): void
{
    requireLogin();

    $currentRole = (string) $_SESSION['role'];

    if (!in_array($currentRole, $allowedRoles, true)) {
        http_response_code(403);
        exit('403 Forbidden: Role Anda tidak diizinkan mengakses halaman ini.');
    }
}
