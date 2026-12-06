<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

try {
    $pdo = database();
    $rows = $pdo->query(
        "SELECT id, project_title, project_description, project_category, technologies,
                project_image, github_url, demo_url, sort_order
         FROM projects
         ORDER BY sort_order ASC, id ASC"
    )->fetchAll();

    $projects = array_map(static function (array $row) {
        $tags = array_filter(array_map('trim', explode(',', (string) $row['technologies'])));
        return [
            'id'          => (int) $row['id'],
            'title'       => (string) $row['project_title'],
            'description' => (string) $row['project_description'],
            'category'    => (string) ($row['project_category'] ?? 'Project'),
            'image'       => (string) $row['project_image'],
            'tags'        => array_values($tags),
            'github'      => (string) ($row['github_url'] ?? ''),
            'demo'        => (string) ($row['demo_url'] ?? ''),
        ];
    }, $rows);

    jsonSuccess($projects);
} catch (Throwable $e) {
    jsonError(500, $e->getMessage());
}