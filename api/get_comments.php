<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonError(405, 'Method not allowed. Use GET.');
}

try {
    $pdo = database();
    $rows = $pdo->query(
        "SELECT id, name, message, avatar, created_at
         FROM comments
         WHERE is_approved = 1
         ORDER BY created_at DESC"
    )->fetchAll();

    $comments = array_map(static function (array $row): array {
        return [
            'id'        => (int) $row['id'],
            'name'      => (string) $row['name'],
            'message'   => (string) $row['message'],
            'avatar'    => (string) ($row['avatar'] ?? ''),
            'created_at'=> (string) $row['created_at'],
        ];
    }, $rows);

    jsonSuccess($comments);
} catch (Throwable $e) {
    jsonError(500, $e->getMessage());
}