<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    jsonError(405, 'Method not allowed. Use GET.');
}

try {
    $rows = database()->query(
        'SELECT id, title, description, activity_file
         FROM activities
         WHERE is_published = 1
         ORDER BY sort_order ASC, id ASC'
    )->fetchAll();

    $activities = array_map(static fn (array $row): array => [
        'id' => (int) $row['id'],
        'title' => (string) $row['title'],
        'description' => (string) $row['description'],
        'file' => (string) $row['activity_file'],
    ], $rows);

    jsonSuccess($activities);
} catch (Throwable $e) {
    error_log('Activities API error: ' . $e->getMessage());
    jsonError(500, 'Unable to load activities right now.');
}
