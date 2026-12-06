<?php
declare(strict_types=1);

$frontendIndex = __DIR__ . '/client/dist/index.html';

if (!is_file($frontendIndex)) {
    http_response_code(503);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'The React portfolio build is missing. Run npm run build from the client directory.';
    exit;
}

$html = file_get_contents($frontendIndex);
if ($html === false) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'The React portfolio build could not be read.';
    exit;
}

// Keep Vite assets in their build directory instead of colliding with the site's public assets.
$html = str_replace('./assets/', './client/dist/assets/', $html);

$scriptDirectory = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$appBase = rtrim($scriptDirectory, '/');
$appBase = $appBase === '' ? '/' : $appBase . '/';
$appBaseAttribute = htmlspecialchars($appBase, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$html = str_replace(
    '</head>',
    '<meta name="php-app-base" content="' . $appBaseAttribute . '">' . PHP_EOL . '</head>',
    $html,
    $replacements
);

if ($replacements !== 1) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'The React portfolio build is missing its document head.';
    exit;
}

header('Content-Type: text/html; charset=UTF-8');
echo $html;
