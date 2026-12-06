<?php
declare(strict_types=1);

$projectRoot = dirname(__DIR__);
$envFile = $projectRoot . '/.env';
$autoload = $projectRoot . '/vendor/autoload.php';

if (is_file($envFile)) {
    if (!is_file($autoload)) {
        throw new RuntimeException('Composer dependencies are missing; run composer install before loading .env.');
    }

    require_once $autoload;
    try {
        Dotenv\Dotenv::createUnsafeImmutable($projectRoot)->load();
    } catch (Dotenv\Exception\InvalidFileException) {
        throw new RuntimeException('.env syntax is invalid. Quote values containing spaces or special characters.');
    }
}
