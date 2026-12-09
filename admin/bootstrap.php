<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/cloudinary_storage.php';

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https',
    'httponly' => true,
    'samesite' => 'Lax',
]);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function admin_csrf_token(): string
{
    if (!isset($_SESSION['admin_csrf_token'])) {
        $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['admin_csrf_token'];
}

function admin_csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(admin_csrf_token()) . '">';
}

function admin_verify_post(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        http_response_code(405);
        exit('Method not allowed.');
    }

    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(admin_csrf_token(), $token)) {
        http_response_code(400);
        exit('The form expired or its security token is invalid. Reload the page and try again.');
    }
}

function admin_require_login(): void
{
    if (empty($_SESSION['admin_user_id'])) {
        header('Location: login.php');
        exit;
    }
}

function admin_post_string(string $key): string
{
    $value = $_POST[$key] ?? '';

    return is_string($value) ? trim($value) : '';
}

function admin_post_raw_string(string $key): string
{
    $value = $_POST[$key] ?? '';

    return is_string($value) ? $value : '';
}

function admin_local_asset_is_valid(string $path, bool $required = true): bool
{
    if ($path === '') {
        return !$required;
    }

    if (admin_cloudinary_asset_is_valid($path, 'image')) {
        return true;
    }

    return preg_match('#^assets/images/[A-Za-z0-9._/-]+$#', $path) === 1
        && !str_contains($path, '..')
        && is_file(__DIR__ . '/../' . $path);
}

function admin_certificate_file_is_valid(string $path, bool $required = true): bool
{
    if ($path === '') {
        return !$required;
    }

    if (admin_cloudinary_asset_is_valid($path, 'raw')) {
        return true;
    }

    return preg_match('#^assets/certificates/[A-Za-z0-9._() /-]+\.pdf$#i', $path) === 1
        && !str_contains($path, '..')
        && is_file(__DIR__ . '/../' . $path);
}

function admin_activity_file_is_valid(string $path, bool $required = true): bool
{
    if ($path === '') {
        return !$required;
    }

    if (admin_cloudinary_asset_is_valid($path, 'raw')) {
        $assetPath = parse_url($path, PHP_URL_PATH);
        return is_string($assetPath) && str_ends_with(strtolower($assetPath), '.zip');
    }

    return preg_match('#^assets/Activities/[A-Za-z0-9._() &,/-]+\.zip$#i', $path) === 1
        && !str_contains($path, '..')
        && is_file(__DIR__ . '/../' . $path);
}

function admin_cloudinary_asset_is_valid(string $url, string $resourceType): bool
{
    if (!in_array($resourceType, ['image', 'raw'], true)) {
        return false;
    }

    $cloudName = trim((string) (getenv('CLOUDINARY_CLOUD_NAME') ?: ''));
    $parts = parse_url($url);

    return $cloudName !== ''
        && is_array($parts)
        && ($parts['scheme'] ?? '') === 'https'
        && ($parts['host'] ?? '') === 'res.cloudinary.com'
        && str_starts_with(
            (string) ($parts['path'] ?? ''),
            '/' . $cloudName . '/' . $resourceType . '/upload/'
        );
}

function admin_asset_href(string $path): string
{
    if (
        admin_cloudinary_asset_is_valid($path, 'image')
        || admin_cloudinary_asset_is_valid($path, 'raw')
    ) {
        return $path;
    }

    return '../' . $path;
}

function admin_document_asset_is_valid(string $path, bool $required = true): bool
{
    if ($path === '') {
        return !$required;
    }

    if (
        admin_cloudinary_asset_is_valid($path, 'image')
        || admin_cloudinary_asset_is_valid($path, 'raw')
    ) {
        return true;
    }

    return preg_match('#^assets/(images|certificates|documents)/[A-Za-z0-9._() /-]+\.[A-Za-z0-9]+$#i', $path) === 1
        && !str_contains($path, '..')
        && is_file(__DIR__ . '/../' . $path);
}

function admin_http_url_is_valid(string $url): bool
{
    if ($url === '') {
        return true;
    }

    if (filter_var($url, FILTER_VALIDATE_URL) === false) {
        return false;
    }

    return in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true);
}

function admin_flash_set(string $type, string $message): void
{
    $_SESSION['admin_flash'] = ['type' => $type, 'message' => $message];
}

function admin_flash_get(): ?array
{
    $flash = $_SESSION['admin_flash'] ?? null;
    unset($_SESSION['admin_flash']);

    return is_array($flash) ? $flash : null;
}

function admin_redirect(string $location): never
{
    header('Location: ' . $location);
    exit;
}
