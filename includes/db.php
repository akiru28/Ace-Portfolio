<?php
declare(strict_types=1);

require_once __DIR__ . '/env.php';

function database(): PDO
{
    static $connection = null;

    if ($connection instanceof PDO) {
        return $connection;
    }

    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $port = getenv('DB_PORT') ?: '3306';
    $name = getenv('DB_NAME') ?: 'ace_portfolio_db';
    $username = getenv('DB_USER') ?: 'root';
    $password = getenv('DB_PASSWORD');

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $host,
        $port,
        $name
    );

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    $sslCa = getenv('DB_SSL_CA');
    if ($sslCa !== false && $sslCa !== '') {
        if (!is_file($sslCa)) {
            throw new RuntimeException('The configured database CA certificate file does not exist.');
        }

        $options[PDO::MYSQL_ATTR_SSL_CA] = $sslCa;
        $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
    }

    $connection = new PDO($dsn, $username, $password === false ? '' : $password, $options);

    $connection->exec(
        'CREATE TABLE IF NOT EXISTS certificates (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(180) NOT NULL,
            issuer VARCHAR(180) NOT NULL DEFAULT "",
            certificate_file VARCHAR(255) NOT NULL,
            sort_order INT NOT NULL DEFAULT 0,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uq_certificates_file (certificate_file)
        ) ENGINE=InnoDB'
    );

    $connection->exec(
        'CREATE TABLE IF NOT EXISTS contact_messages (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL,
            message TEXT NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            is_read TINYINT UNSIGNED NOT NULL DEFAULT 0,
            INDEX idx_contact_messages_created (created_at DESC)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );

    $seedCertificates = [
        ['Junior Philippine Computer Society Membership', 'JPCS - CSPC Chapter', 'assets/certificates/JPCS_Certificate.pdf', 1],
        ['Cybersecurity Fundamentals', 'Certificate', 'assets/certificates/Midterm_LT1_Beralde_Ace.pdf', 2],
        ['Certificate 1', 'ACE F. Beralde', 'assets/certificates/ACE F. BERALDE.pdf', 3],
        ['Certificate 2', 'ACE F. Beralde', 'assets/certificates/ACE F. BERALDE (1).pdf', 4],
    ];
    $certificateCount = (int) $connection->query('SELECT COUNT(*) FROM certificates')->fetchColumn();
    if ($certificateCount === 0) {
        $seedStatement = $connection->prepare(
            'INSERT INTO certificates (title, issuer, certificate_file, sort_order)
             VALUES (:title, :issuer, :file, :sort_order)'
        );
        foreach ($seedCertificates as [$title, $issuer, $file, $sortOrder]) {
            $absoluteFile = dirname(__DIR__) . '/' . $file;
            if (is_file($absoluteFile)) {
                $seedStatement->execute([
                    'title' => $title,
                    'issuer' => $issuer,
                    'file' => $file,
                    'sort_order' => $sortOrder,
                ]);
            }
        }
    }

    return $connection;
}
