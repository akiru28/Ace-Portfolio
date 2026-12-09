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
        'CREATE TABLE IF NOT EXISTS activities (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(180) NOT NULL,
            description TEXT NOT NULL,
            activity_file VARCHAR(500) NOT NULL,
            sort_order INT NOT NULL DEFAULT 0,
            is_published TINYINT UNSIGNED NOT NULL DEFAULT 1,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uq_activities_file (activity_file),
            INDEX idx_activities_public_order (is_published, sort_order, id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );

    $seedActivities = [
        ['PHP Variables, Arrays, Constants, and NULL', 'assets/Activities/PHP Variables, Arrays, Constants, and NULL.zip', 1],
        ['PHP Operators', 'assets/Activities/(PHP Operators).zip', 2],
        ['PHP Operators — Exercises', 'assets/Activities/(PHP Operators) 2.zip', 3],
        ['Conditional Statements and Switch', 'assets/Activities/ConditionalStatementsAndSwitch.zip', 4],
        ['Loops and Functions', 'assets/Activities/Loops and Functions.zip', 5],
        ['Arrays 1', 'assets/Activities/Array 1.zip', 6],
        ['Arrays 3–5', 'assets/Activities/Array3-5.zip', 7],
        ['PHP Date, Time, File Handling, and Include', 'assets/Activities/Php Date & Time, Handling, & Include.zip', 8],
        ['PHP Forms', 'assets/Activities/PHP_Forms.zip', 9],
        ['PHP File Upload, Cookies, Sessions, and JavaScript', 'assets/Activities/PHP FILE UPLOAD, COOKIES, SESSIONS, AND INTRODUCTION TO JAVASCRIPT.zip', 10],
        ['Personal Profile Website', 'assets/Activities/Personal Profile Website.zip', 11],
    ];
    $activitySeedStatement = $connection->prepare(
        'INSERT IGNORE INTO activities (title, description, activity_file, sort_order)
         VALUES (:title, "", :activity_file, :sort_order)'
    );
    foreach ($seedActivities as [$title, $activityFile, $sortOrder]) {
        if (is_file(dirname(__DIR__) . '/' . $activityFile)) {
            $activitySeedStatement->execute([
                'title' => $title,
                'activity_file' => $activityFile,
                'sort_order' => $sortOrder,
            ]);
        }
    }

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

    $connection->exec(
        'CREATE TABLE IF NOT EXISTS achievements (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(180) NOT NULL,
            category VARCHAR(100) NOT NULL DEFAULT "",
            issuer VARCHAR(180) NOT NULL DEFAULT "",
            achievement_date VARCHAR(80) NOT NULL DEFAULT "",
            description TEXT NOT NULL,
            achievement_link VARCHAR(255) NOT NULL DEFAULT "",
            sort_order INT NOT NULL DEFAULT 0,
            is_published TINYINT UNSIGNED NOT NULL DEFAULT 1,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uq_achievements_identity (title, issuer, achievement_date),
            INDEX idx_achievements_public_order (is_published, sort_order, id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );

    $connection->exec(
        'CREATE TABLE IF NOT EXISTS resume_content (
            id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
            summary TEXT NOT NULL,
            coursework TEXT NOT NULL,
            education_achievements TEXT NOT NULL,
            skills TEXT NOT NULL,
            languages TEXT NOT NULL,
            hobbies TEXT NOT NULL,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );
    $connection->exec(
        'INSERT IGNORE INTO resume_content
            (id, summary, coursework, education_achievements, skills, languages, hobbies)
         VALUES
            (1,
             "A motivated 3rd-year Bachelor of Science in Information Technology student at Camarines Sur Polytechnic Colleges, College of Computer Studies. Adaptable and hardworking, with a strong sense of responsibility and a willingness to learn. Eager to gain professional experience, apply academic knowledge to practical work, and contribute reliably to a team.",
             "Information Assurance\nCyber Security\nIT Security and Management\nPlatform Security\nWeb Application Development\nWeb Systems and Technologies\nInformation Management",
             "High Honors\nBest in CCS\nBest in Work Immersion",
             "Continuous Learning\nCommunication\nTeamwork & Collaboration\nAdaptability & Flexibility\nPositive attitude\nBasic AI Readiness\nVideo editing\nProficient in Microsoft Word",
             "Filipino (Native) - C1\nEnglish (Conversation) - B2",
             "Watching anime\nListening to music\nOnline games\nJogging\nWatching reels\nLearning tech and coding\nPlaying Guitar")'
    );

    $connection->exec(
        'CREATE TABLE IF NOT EXISTS site_content (
            id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
            availability_text VARCHAR(120) NOT NULL DEFAULT "",
            hero_roles TEXT NOT NULL,
            spotify_playlist_url VARCHAR(255) NOT NULL DEFAULT "",
            about_badge VARCHAR(100) NOT NULL DEFAULT "",
            about_tagline VARCHAR(150) NOT NULL DEFAULT "",
            about_role VARCHAR(100) NOT NULL DEFAULT "",
            about_heading VARCHAR(150) NOT NULL DEFAULT "Curious by nature.",
            about_heading_accent VARCHAR(150) NOT NULL DEFAULT "Builder by choice.",
            about_description VARCHAR(500) NOT NULL DEFAULT "A little about the person, process, and learning journey behind the work.",
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );

    $aboutContentColumns = [
        'about_heading' => 'VARCHAR(150) NOT NULL DEFAULT "Curious by nature."',
        'about_heading_accent' => 'VARCHAR(150) NOT NULL DEFAULT "Builder by choice."',
        'about_description' => 'VARCHAR(500) NOT NULL DEFAULT "A little about the person, process, and learning journey behind the work."',
    ];
    $existingAboutColumns = $connection->query(
        "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'site_content'
         AND COLUMN_NAME IN ('about_heading', 'about_heading_accent', 'about_description')"
    )->fetchAll(PDO::FETCH_COLUMN);
    foreach ($aboutContentColumns as $column => $definition) {
        if (!in_array($column, $existingAboutColumns, true)) {
            $connection->exec('ALTER TABLE site_content ADD COLUMN `' . $column . '` ' . $definition);
        }
    }

    $connection->exec(
        'INSERT IGNORE INTO site_content
            (id, availability_text, hero_roles, spotify_playlist_url, about_badge, about_tagline, about_role,
             about_heading, about_heading_accent, about_description)
         VALUES
            (1, "Available for opportunities", "Matulog\nMagkape\nMag Milktea\nWala Lang",
             "https://open.spotify.com/playlist/0XMH8woVDOeQMGIp5jrjSD",
             "Digital craftsman", "Design · Code · Iterate", "Full-stack developer",
             "Curious by nature.", "Builder by choice.",
             "A little about the person, process, and learning journey behind the work.")'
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
