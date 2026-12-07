<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../includes/cloudinary_storage.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonError(405, 'Method not allowed. Use POST.');
}

$storedAvatarPath = null;

try {
    if (!isset($_POST['name'], $_POST['message']) || !is_string($_POST['name']) || !is_string($_POST['message'])) {
        jsonError(400, 'Name and message are required.');
    }

    $name = sanitize($_POST['name']);
    $message = sanitize($_POST['message']);

    if (strlen($name) < 2 || strlen($name) > 100) {
        jsonError(400, 'Name must be between 2 and 100 characters.', ['name' => 'Invalid name length']);
    }
    if (strlen($message) < 3 || strlen($message) > 1000) {
        jsonError(400, 'Message must be between 3 and 1000 characters.', ['message' => 'Invalid message length']);
    }

    $avatarPath = '';
    $upload = $_FILES['avatar'] ?? null;

    if (is_array($upload) && $upload['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($upload['error'] !== UPLOAD_ERR_OK) {
            jsonError(400, 'Avatar upload failed. Please choose another image.', ['avatar' => 'Upload failed']);
        }
        if ($upload['size'] > 2 * 1024 * 1024) {
            jsonError(400, 'Image too large (max 2 MB).', ['avatar' => 'File too large']);
        }

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
        ];
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($upload['tmp_name']);
        $imageInfo = getimagesize($upload['tmp_name']);

        if (!isset($allowedTypes[$mime]) || $imageInfo === false || $imageInfo['mime'] !== $mime) {
            jsonError(400, 'Invalid image type. Use JPG, PNG, GIF, or WEBP.', ['avatar' => 'Invalid image type']);
        }

        if (upload_storage_uses_cloudinary()) {
            $avatarPath = upload_asset_to_cloudinary(
                (string) $upload['tmp_name'],
                'portfolio/avatars',
                'image'
            );
        } else {
            $uploadDir = __DIR__ . '/../assets/uploads/avatars';
            if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
                throw new RuntimeException('Avatar upload directory could not be created.');
            }

            $fileName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mime];
            $destination = $uploadDir . DIRECTORY_SEPARATOR . $fileName;
            if (!move_uploaded_file($upload['tmp_name'], $destination)) {
                throw new RuntimeException('Avatar upload could not be saved.');
            }

            $avatarPath = 'assets/uploads/avatars/' . $fileName;
            $storedAvatarPath = $destination;
        }
    }

    $pdo = database();
    $statement = $pdo->prepare(
        'INSERT INTO comments (name, message, avatar, is_approved) VALUES (:name, :message, :avatar, 0)'
    );
    $statement->execute([
        'name' => $name,
        'message' => $message,
        'avatar' => $avatarPath !== '' ? $avatarPath : null,
    ]);

    $commentId = (int) $pdo->lastInsertId();
    $select = $pdo->prepare(
        'SELECT id, name, message, avatar, created_at FROM comments WHERE id = :id'
    );
    $select->execute(['id' => $commentId]);
    $comment = $select->fetch();

    if (!is_array($comment)) {
        throw new RuntimeException('Saved comment could not be retrieved.');
    }

    jsonSuccess([
        'id' => (int) $comment['id'],
        'name' => (string) $comment['name'],
        'message' => (string) $comment['message'],
        'avatar' => (string) ($comment['avatar'] ?? ''),
        'created_at' => (string) $comment['created_at'],
        'is_approved' => false,
    ], 'Your guestbook message was submitted and is waiting for approval.');
} catch (Throwable $e) {
    if ($storedAvatarPath !== null && is_file($storedAvatarPath)) {
        unlink($storedAvatarPath);
    }
    error_log('Comment API error: ' . $e->getMessage());
    jsonError(500, 'Unable to save your comment right now.');
}
