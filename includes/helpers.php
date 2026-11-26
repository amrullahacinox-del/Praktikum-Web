<?php
declare(strict_types=1);

// =============================================
// CAHAYA ILMU - HELPER FUNCTIONS
// =============================================

// 1. Mengamankan output HTML
function e($value): string {

    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );

}


// 2. Redirect halaman
function redirect(string $path): void {

    $url = APP_URL . '/' . ltrim($path, '/');

    header('Location: ' . $url);

    exit;

}


// 3. Mengirim response JSON
function jsonResponse(
    array $data,
    int $statusCode = 200
): void {

    http_response_code($statusCode);

    header('Content-Type: application/json; charset=utf-8');

    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES |
        JSON_INVALID_UTF8_SUBSTITUTE
    );

    exit;

}


// 4. Memeriksa metode POST
function isPostRequest(): bool {

    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';

}


// 5. Mengambil input JSON
function getJsonInput(): array {

    $input = file_get_contents('php://input');

    $data = json_decode($input ?: '', true);

    return is_array($data) ? $data : [];

}
