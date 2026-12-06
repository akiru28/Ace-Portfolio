<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

try {
    $pdo = database();
    $rows = $pdo->query(
        'SELECT id, title, issuer, certificate_file, sort_order
         FROM certificates
         ORDER BY sort_order ASC, id ASC'
    )->fetchAll();

    $certificates = array_map(static function (array $row): array {
        return [
            'id' => (int) $row['id'],
            'title' => (string) $row['title'],
            'issuer' => (string) $row['issuer'],
            'file' => (string) $row['certificate_file'],
        ];
    }, $rows);

    jsonSuccess($certificates);
} catch (Throwable $e) {
    jsonError(500, $e->getMessage());
}
