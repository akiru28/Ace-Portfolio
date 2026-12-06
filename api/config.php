<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/env.php';

// ============================================================================
// API Configuration & CORS
// ============================================================================

$defaultAllowedOrigins = [
    'http://localhost:5173',
    'http://127.0.0.1:5173',
    'http://localhost:3000',
    'http://127.0.0.1:3000',
];
$configuredOrigins = getenv('CORS_ALLOWED_ORIGINS');
$allowedOrigins = $configuredOrigins === false
    ? $defaultAllowedOrigins
    : array_values(array_filter(array_map('trim', explode(',', $configuredOrigins))));

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

header('Vary: Origin');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Content-Type: application/json; charset=UTF-8');

if ($origin !== '') {
    if (!in_array($origin, $allowedOrigins, true)) {
        http_response_code(403);
        exit();
    }

    header("Access-Control-Allow-Origin: $origin");
}

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit();
}

require_once __DIR__ . '/../includes/db.php';

function jsonResponse(int $statusCode, array $data): void
{
    http_response_code($statusCode);
    echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function jsonError(int $statusCode, string $message, array $errors = []): void
{
    jsonResponse($statusCode, [
        'success' => false,
        'error' => $message,
        'errors' => $errors,
    ]);
}

function jsonSuccess(array $data = [], string $message = 'OK'): void
{
    jsonResponse(200, [
        'success' => true,
        'message' => $message,
        'data' => $data,
    ]);
}

function getJsonBody(): array
{
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function sanitize(string $value): string
{
    return trim(strip_tags($value));
}