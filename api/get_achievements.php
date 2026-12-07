<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    jsonError(405, 'Method not allowed. Use GET.');
}

try {
    $rows = database()->query(
        'SELECT id, title, category, issuer, achievement_date, description, achievement_link
         FROM achievements
         WHERE is_published = 1
         ORDER BY sort_order ASC, id ASC'
    )->fetchAll();

    $achievements = array_map(static fn (array $row): array => [
        'id' => (int) $row['id'],
        'title' => (string) $row['title'],
        'category' => (string) $row['category'],
        'issuer' => (string) $row['issuer'],
        'date' => (string) $row['achievement_date'],
        'description' => (string) $row['description'],
        'link' => (string) $row['achievement_link'],
    ], $rows);

    jsonSuccess($achievements);
} catch (Throwable $e) {
    error_log('Achievements API error: ' . $e->getMessage());
    jsonError(500, 'Unable to load achievements right now.');
}
