CREATE DATABASE IF NOT EXISTS ace_portfolio_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE ace_portfolio_db;

CREATE TABLE IF NOT EXISTS personal_info (
    id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    short_name VARCHAR(80) NOT NULL DEFAULT '',
    professional_title VARCHAR(150) NOT NULL DEFAULT '',
    tagline VARCHAR(500) NOT NULL DEFAULT '',
    about_me TEXT NOT NULL,
    about_journey TEXT NOT NULL,
    about_goal TEXT NOT NULL,
    email VARCHAR(150) NOT NULL DEFAULT '',
    phone VARCHAR(50) NOT NULL DEFAULT '',
    address VARCHAR(255) NOT NULL DEFAULT '',
    profile_image VARCHAR(255) NOT NULL DEFAULT '',
    about_image VARCHAR(255) NOT NULL DEFAULT '',
    photo_label VARCHAR(80) NOT NULL DEFAULT '',
    course VARCHAR(150) NOT NULL DEFAULT '',
    resume_path VARCHAR(255) NOT NULL DEFAULT '',
    social_facebook VARCHAR(255) NOT NULL DEFAULT '',
    social_github VARCHAR(255) NOT NULL DEFAULT '',
    social_linkedin VARCHAR(255) NOT NULL DEFAULT '',
    social_instagram VARCHAR(255) NOT NULL DEFAULT '',
    stat_years VARCHAR(30) NOT NULL DEFAULT '',
    stat_projects VARCHAR(30) NOT NULL DEFAULT '',
    stat_technologies VARCHAR(30) NOT NULL DEFAULT '',
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS skills (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    skill_name VARCHAR(150) NOT NULL,
    category VARCHAR(150) NOT NULL,
    proficiency TINYINT UNSIGNED NULL,
    description TEXT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_skills_name_category (skill_name, category),
    CONSTRAINT chk_skills_proficiency CHECK (proficiency IS NULL OR proficiency BETWEEN 1 AND 100)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS projects (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    project_title VARCHAR(180) NOT NULL,
    project_description TEXT NOT NULL,
    project_category VARCHAR(150) NOT NULL DEFAULT '',
    technologies VARCHAR(500) NOT NULL DEFAULT '',
    project_image VARCHAR(255) NOT NULL DEFAULT '',
    github_url VARCHAR(255) NOT NULL DEFAULT '',
    demo_url VARCHAR(255) NOT NULL DEFAULT '',
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_projects_title (project_title)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS experience (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    organization VARCHAR(180) NOT NULL DEFAULT '',
    description TEXT NOT NULL,
    period VARCHAR(80) NOT NULL,
    entry_type ENUM('experience', 'education', 'milestone') NOT NULL DEFAULT 'milestone',
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_experience_title_period (title, period)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS certificates (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    issuer VARCHAR(180) NOT NULL DEFAULT '',
    certificate_file VARCHAR(255) NOT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_certificates_file (certificate_file)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS comments (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    avatar VARCHAR(255) NULL DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    is_approved TINYINT UNSIGNED NOT NULL DEFAULT 1,
    INDEX idx_comments_created (created_at DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    is_read TINYINT UNSIGNED NOT NULL DEFAULT 0,
    INDEX idx_contact_messages_created (created_at DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB;

INSERT INTO personal_info (
    id, full_name, short_name, professional_title, tagline, about_me, about_journey, about_goal,
    email, phone, address, profile_image, about_image, photo_label, course, resume_path,
    social_facebook, social_github, social_linkedin, social_instagram,
    stat_years, stat_projects, stat_technologies
) VALUES (
    1,
    'Ace Beralde',
    'Ace',
    'Full-Stack Developer',
    'A passionate developer creating modern, interactive, and immersive digital experiences.',
    'I''m a BSIT student at Camarines Sur Polytechnic Colleges with a deep passion for software development. I love turning complex problems into elegant, user-friendly digital experiences.',
    'My journey started with curiosity about how websites work. Now I build full-stack applications, explore UI/UX design, and push the boundaries of what''s possible on the web.',
    'My goal is to become a world-class Software Engineer who builds products that make a real impact.',
    'acberalde@my.cspc.edu.ph',
    '+63 997 144 2105',
    'Nabua, Cam Sur, Bicol Region, Philippines',
    'assets/images/ace-haha.jpg',
    'assets/images/ace-profile.jpg',
    'POGI',
    'Bachelor of Science in Information Technology',
    'assets/images/resume.docx',
    'https://facebook.com/aceberalde',
    'https://github.com/aceberalde',
    'https://linkedin.com/in/aceberalde',
    'https://instagram.com/aceberalde',
    '2+',
    '12+',
    '20+'
)
ON DUPLICATE KEY UPDATE id = VALUES(id);

INSERT INTO skills (skill_name, category, proficiency, description, sort_order) VALUES
    ('React', 'Frontend', NULL, NULL, 1),
    ('HTML', 'Frontend', NULL, NULL, 2),
    ('CSS', 'Frontend', NULL, NULL, 3),
    ('JavaScript', 'Frontend', NULL, NULL, 4),
    ('Tailwind CSS', 'Frontend', NULL, NULL, 5),
    ('Node.js', 'Backend', NULL, NULL, 1),
    ('Express.js', 'Backend', NULL, NULL, 2),
    ('PHP', 'Backend', NULL, NULL, 3),
    ('MySQL', 'Database', NULL, NULL, 1),
    ('PostgreSQL', 'Database', NULL, NULL, 2),
    ('Supabase', 'Database', NULL, NULL, 3),
    ('Git', 'Tools', NULL, NULL, 1),
    ('VS Code', 'Tools', NULL, NULL, 2),
    ('Figma', 'Tools', NULL, NULL, 3),
    ('Firebase', 'Tools', NULL, NULL, 4)
ON DUPLICATE KEY UPDATE skill_name = VALUES(skill_name);

INSERT INTO projects (
    project_title, project_description, project_category, technologies, project_image,
    github_url, demo_url, sort_order
) VALUES
    ('Rental Management System', 'Full-stack rental platform with booking, payments, and admin dashboard.', 'Web Application', 'React, Node.js, MySQL', 'assets/images/home.png', '', '', 1),
    ('Java Messaging Application', 'Real-time messaging app built with Java and socket programming.', 'Desktop Application', 'Java, Sockets, Swing', 'assets/images/delta.png', '', '', 2),
    ('NGL Anonymous Messaging', 'Anonymous messaging website with shareable links and reactions.', 'Web Application', 'React, Firebase, Tailwind', 'assets/images/project-1.png', '', '', 3),
    ('Portfolio Website', 'Cinematic personal portfolio with 3D effects and smooth animations.', 'Web Application', 'React, Three.js, GSAP', 'assets/images/home.png', 'https://github.com/aceberalde/portfolio', 'https://aceberalde.github.io/portfolio/', 4)
ON DUPLICATE KEY UPDATE project_title = VALUES(project_title);

INSERT INTO experience (title, organization, description, period, entry_type, sort_order) VALUES
    ('Started BSIT at CSPC', 'Camarines Sur Polytechnic Colleges', 'Began Information Technology journey at Camarines Sur Polytechnic Colleges.', '2024', 'education', 1),
    ('Frontend Development', '', 'Mastered React, Tailwind CSS, and modern UI/UX principles.', '2025', 'milestone', 2),
    ('Backend & Databases', '', 'Learned Node.js, Express, MySQL, PostgreSQL, and Supabase.', '2026', 'milestone', 3),
    ('UI/UX & Full-Stack Projects', '', 'Built complete applications and explored design systems with Figma.', '2026', 'milestone', 4)
ON DUPLICATE KEY UPDATE title = VALUES(title);
