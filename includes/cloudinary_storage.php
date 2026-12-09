<?php
declare(strict_types=1);

require_once __DIR__ . '/env.php';

function upload_storage_uses_cloudinary(): bool
{
    $storage = getenv('UPLOAD_STORAGE');

    return is_string($storage) && strtolower(trim($storage)) === 'cloudinary';
}

function upload_asset_to_cloudinary(string $temporaryFile, string $folder, string $resourceType, string $rawExtension = 'pdf'): string
{
    if (!is_file($temporaryFile)) {
        throw new RuntimeException('The uploaded file is unavailable.');
    }
    if (!in_array($resourceType, ['image', 'raw'], true)) {
        throw new InvalidArgumentException('Unsupported Cloudinary resource type.');
    }
    if ($resourceType === 'raw' && preg_match('/^[A-Za-z0-9]+$/', $rawExtension) !== 1) {
        throw new InvalidArgumentException('Unsupported raw asset extension.');
    }

    $cloudName = trim((string) (getenv('CLOUDINARY_CLOUD_NAME') ?: ''));
    $apiKey = trim((string) (getenv('CLOUDINARY_API_KEY') ?: ''));
    $apiSecret = trim((string) (getenv('CLOUDINARY_API_SECRET') ?: ''));
    $autoload = dirname(__DIR__) . '/vendor/autoload.php';

    if ($cloudName === '' || $apiKey === '' || $apiSecret === '') {
        throw new RuntimeException('Cloudinary storage is enabled, but its credentials are not configured.');
    }
    if (!is_file($autoload)) {
        throw new RuntimeException('Composer dependencies are missing; install them before uploading files.');
    }

    require_once $autoload;

    try {
        \Cloudinary\Configuration\Configuration::instance([
            'cloud' => [
                'cloud_name' => $cloudName,
                'api_key' => $apiKey,
                'api_secret' => $apiSecret,
            ],
            'url' => ['secure' => true],
        ]);

        $publicId = bin2hex(random_bytes(16));
        if ($resourceType === 'raw') {
            $publicId .= '.' . strtolower($rawExtension);
        }

        $result = (new \Cloudinary\Api\Upload\UploadApi())->upload($temporaryFile, [
            'folder' => $folder,
            'public_id' => $publicId,
            'resource_type' => $resourceType,
            'overwrite' => false,
        ]);
        $secureUrl = $result['secure_url'] ?? null;
        $urlParts = is_string($secureUrl) ? parse_url($secureUrl) : false;

        if (
            !is_array($urlParts)
            || ($urlParts['scheme'] ?? '') !== 'https'
            || ($urlParts['host'] ?? '') !== 'res.cloudinary.com'
        ) {
            throw new RuntimeException('Cloudinary returned an invalid secure asset URL.');
        }

        return $secureUrl;
    } catch (Throwable $exception) {
        error_log('Cloudinary upload failed: ' . $exception->getMessage());
        throw new RuntimeException('Cloud storage upload failed. Check Cloudinary settings and the server logs.');
    }
}
