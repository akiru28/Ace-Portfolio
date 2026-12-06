<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

try {
    $pdo = database();
    $rows = $pdo->query(
        "SELECT id, period, title, organization, description, entry_type, sort_order
         FROM experience
         ORDER BY sort_order ASC, id ASC"
    )->fetchAll();

    $timeline = array_map(static function (array $row): array {
        return [
            'id'           => (int) $row['id'],
            'year'         => (string) $row['period'],
            'title'        => (string) $row['title'],
            'organization' => (string) ($row['organization'] ?? ''),
            'description'  => (string) $row['description'],
            'type'         => (string) $row['entry_type'],
        ];
    }, $rows);

    jsonSuccess($timeline);
} catch (Throwable $e) {
    jsonError(500, $e->getMessage());
}