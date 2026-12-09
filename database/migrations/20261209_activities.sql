CREATE TABLE IF NOT EXISTS activities (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO activities (title, description, activity_file, sort_order) VALUES
    ('PHP Variables, Arrays, Constants, and NULL', '', 'assets/Activities/PHP Variables, Arrays, Constants, and NULL.zip', 1),
    ('PHP Operators', '', 'assets/Activities/(PHP Operators).zip', 2),
    ('PHP Operators — Exercises', '', 'assets/Activities/(PHP Operators) 2.zip', 3),
    ('Conditional Statements and Switch', '', 'assets/Activities/ConditionalStatementsAndSwitch.zip', 4),
    ('Loops and Functions', '', 'assets/Activities/Loops and Functions.zip', 5),
    ('Arrays 1', '', 'assets/Activities/Array 1.zip', 6),
    ('Arrays 3–5', '', 'assets/Activities/Array3-5.zip', 7),
    ('PHP Date, Time, File Handling, and Include', '', 'assets/Activities/Php Date & Time, Handling, & Include.zip', 8),
    ('PHP Forms', '', 'assets/Activities/PHP_Forms.zip', 9),
    ('PHP File Upload, Cookies, Sessions, and JavaScript', '', 'assets/Activities/PHP FILE UPLOAD, COOKIES, SESSIONS, AND INTRODUCTION TO JAVASCRIPT.zip', 10),
    ('Personal Profile Website', '', 'assets/Activities/Personal Profile Website.zip', 11);
