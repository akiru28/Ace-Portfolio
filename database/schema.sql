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

CREATE TABLE IF NOT EXISTS comments (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    avatar VARCHAR(255) NULL DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    is_approved TINYINT UNSIGNED NOT NULL DEFAULT 0,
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

CREATE TABLE IF NOT EXISTS achievements (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    category VARCHAR(100) NOT NULL DEFAULT '',
    issuer VARCHAR(180) NOT NULL DEFAULT '',
    achievement_date VARCHAR(80) NOT NULL DEFAULT '',
    description TEXT NOT NULL,
    achievement_link VARCHAR(255) NOT NULL DEFAULT '',
    sort_order INT NOT NULL DEFAULT 0,
    is_published TINYINT UNSIGNED NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_achievements_identity (title, issuer, achievement_date),
    INDEX idx_achievements_public_order (is_published, sort_order, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS resume_content (
    id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
    summary TEXT NOT NULL,
    coursework TEXT NOT NULL,
    education_achievements TEXT NOT NULL,
    skills TEXT NOT NULL,
    languages TEXT NOT NULL,
    hobbies TEXT NOT NULL,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS site_content (
    id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
    availability_text VARCHAR(120) NOT NULL DEFAULT '',
    hero_roles TEXT NOT NULL,
    spotify_playlist_url VARCHAR(255) NOT NULL DEFAULT '',
    about_badge VARCHAR(100) NOT NULL DEFAULT '',
    about_tagline VARCHAR(150) NOT NULL DEFAULT '',
    about_role VARCHAR(100) NOT NULL DEFAULT '',
    about_heading VARCHAR(150) NOT NULL DEFAULT 'Curious by nature.',
    about_heading_accent VARCHAR(150) NOT NULL DEFAULT 'Builder by choice.',
    about_description VARCHAR(500) NOT NULL DEFAULT 'A little about the person, process, and learning journey behind the work.',
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB;

INSERT IGNORE INTO resume_content
    (id, summary, coursework, education_achievements, skills, languages, hobbies)
VALUES
    (1,
     'A motivated 3rd-year Bachelor of Science in Information Technology student at Camarines Sur Polytechnic Colleges, College of Computer Studies. Adaptable and hardworking, with a strong sense of responsibility and a willingness to learn. Eager to gain professional experience, apply academic knowledge to practical work, and contribute reliably to a team.',
     'Information Assurance
Cyber Security
IT Security and Management
Platform Security
Web Application Development
Web Systems and Technologies
Information Management',
     'High Honors
Best in CCS
Best in Work Immersion',
     'Continuous Learning
Communication
Teamwork & Collaboration
Adaptability & Flexibility
Positive attitude
Basic AI Readiness
Video editing
Proficient in Microsoft Word',
     'Filipino (Native) - C1
English (Conversation) - B2',
     'Watching anime
Listening to music
Online games
Jogging
Watching reels
Learning tech and coding
Playing Guitar');

INSERT IGNORE INTO site_content
    (id, availability_text, hero_roles, spotify_playlist_url, about_badge, about_tagline, about_role,
     about_heading, about_heading_accent, about_description)
VALUES
    (1, 'Available for opportunities', 'Matulog
Magkape
Mag Milktea
Wala Lang',
     'https://open.spotify.com/playlist/0XMH8woVDOeQMGIp5jrjSD',
     'Digital craftsman', 'Design · Code · Iterate', 'Full-stack developer',
     'Curious by nature.', 'Builder by choice.',
     'A little about the person, process, and learning journey behind the work.');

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
    ('Bachelor of Science in Information Technology', 'Camarines Sur Polytechnic Colleges | College of Computer Studies', 'Year level: 3rd year', '2024-Present', 'education', 1),
    ('Senior High School', 'Libon Private High School', 'Technical-Vocational-Livelihood Information and Communications Technology - Computer Systems Servicing (TVL-CSS)', '2022-2024', 'education', 2),
    ('Junior High School', 'Libon Private High School', '', '2018-2022', 'education', 3),
    ('Work Immersion', 'Libon Private High School', 'Assisted faculty members.', '2024', 'experience', 1),
    ('Electric Wiring Assistant', 'Libon Private High School', 'Assisted with wiring the new faculty room.', '2024', 'experience', 2),
    ('ID Printing Assistant', 'Libon Private High School', 'Assisted with printing student IDs.', '2024', 'experience', 3),
    ('Frontend Development', '', 'Mastered React, Tailwind CSS, and modern UI/UX principles.', '2025', 'milestone', 4),
    ('Backend & Databases', '', 'Learned Node.js, Express, MySQL, PostgreSQL, and Supabase.', '2026', 'milestone', 5),
    ('UI/UX & Full-Stack Projects', '', 'Built complete applications and explored design systems with Figma.', '2026', 'milestone', 6)
ON DUPLICATE KEY UPDATE title = VALUES(title);

INSERT IGNORE INTO achievements (title, category, issuer, achievement_date, description, sort_order, is_published) VALUES
    ('Cybersecurity Fundamentals', 'Certificate', 'APNIC Academy', '', 'Completed the APNIC Academy cybersecurity fundamentals course.', 1, 1),
    ('Outstanding Performance in Work Immersion', 'Recognition', 'Libon Private High School', '', 'Recognized for outstanding performance during work immersion.', 2, 1),
    ('2nd Best Editor', 'Film Festival', 'LPHS Film Festival', '2023', 'Recognized as 2nd Best Editor at the LPHS Film Festival.', 3, 1),
    ('2nd Best Film', 'Film Festival', 'LPHS Film Festival', '2023', 'The film received 2nd Best Film at the LPHS Film Festival.', 4, 1),
    ('Service Award', 'Award', 'Libon Private High School', '', 'Recognized with the Libon Private High School Service Award.', 5, 1),
    ('Loyalty Award', 'Award', 'Libon Private High School', '', 'Recognized with the Libon Private High School Loyalty Award.', 6, 1);
