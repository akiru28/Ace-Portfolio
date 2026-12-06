<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

try {
    $pdo = database();
    $rows = $pdo->query(
        "SELECT skill_name, category, proficiency, sort_order
         FROM skills
         ORDER BY CASE category
             WHEN 'Frontend' THEN 1
             WHEN 'Backend' THEN 2
             WHEN 'Database' THEN 3
             WHEN 'Tools' THEN 4
             ELSE 5
         END, category ASC, sort_order ASC, skill_name ASC"
    )->fetchAll();

    $groups = [];
    foreach ($rows as $row) {
        $category = (string) $row['category'];
        $groups[$category][] = [
            'name'         => (string) $row['skill_name'],
            'proficiency'  => $row['proficiency'] !== null ? (int) $row['proficiency'] : null,
        ];
    }

    $result = [];
    foreach ($groups as $category => $skills) {
        $result[] = [
            'category' => $category,
            'count'    => count($skills),
            'skills'   => $skills,
        ];
    }

    jsonSuccess($result);
} catch (Throwable $e) {
    jsonError(500, $e->getMessage());
}