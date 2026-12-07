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
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE comments MODIFY is_approved TINYINT UNSIGNED NOT NULL DEFAULT 0;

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
    (id, availability_text, hero_roles, spotify_playlist_url, about_badge, about_tagline, about_role)
VALUES
    (1, 'Available for opportunities', 'Matulog
Magkape
Mag Milktea
Wala Lang',
     'https://open.spotify.com/playlist/0XMH8woVDOeQMGIp5jrjSD',
     'Digital craftsman', 'Design · Code · Iterate', 'Full-stack developer');

UPDATE experience SET
    title = 'Bachelor of Science in Information Technology',
    organization = 'Camarines Sur Polytechnic Colleges | College of Computer Studies',
    description = 'Year level: 3rd year',
    period = '2024-Present',
    entry_type = 'education',
    sort_order = 1
WHERE title = 'Started BSIT at CSPC' AND period = '2024';

INSERT IGNORE INTO experience (title, organization, description, period, entry_type, sort_order) VALUES
    ('Bachelor of Science in Information Technology', 'Camarines Sur Polytechnic Colleges | College of Computer Studies', 'Year level: 3rd year', '2024-Present', 'education', 1),
    ('Senior High School', 'Libon Private High School', 'Technical-Vocational-Livelihood Information and Communications Technology - Computer Systems Servicing (TVL-CSS)', '2022-2024', 'education', 2),
    ('Junior High School', 'Libon Private High School', '', '2018-2022', 'education', 3),
    ('Work Immersion', 'Libon Private High School', 'Assisted faculty members.', '2024', 'experience', 1),
    ('Electric Wiring Assistant', 'Libon Private High School', 'Assisted with wiring the new faculty room.', '2024', 'experience', 2),
    ('ID Printing Assistant', 'Libon Private High School', 'Assisted with printing student IDs.', '2024', 'experience', 3);

INSERT INTO achievements (title, category, issuer, achievement_date, description, sort_order, is_published)
SELECT 'Cybersecurity Fundamentals', 'Certificate', 'APNIC Academy', '', 'Completed the APNIC Academy cybersecurity fundamentals course.', 1, 1
WHERE NOT EXISTS (SELECT 1 FROM achievements WHERE title = 'Cybersecurity Fundamentals' AND issuer = 'APNIC Academy');
INSERT INTO achievements (title, category, issuer, achievement_date, description, sort_order, is_published)
SELECT 'Outstanding Performance in Work Immersion', 'Recognition', 'Libon Private High School', '', 'Recognized for outstanding performance during work immersion.', 2, 1
WHERE NOT EXISTS (SELECT 1 FROM achievements WHERE title = 'Outstanding Performance in Work Immersion' AND issuer = 'Libon Private High School');
INSERT INTO achievements (title, category, issuer, achievement_date, description, sort_order, is_published)
SELECT '2nd Best Editor', 'Film Festival', 'LPHS Film Festival', '2023', 'Recognized as 2nd Best Editor at the LPHS Film Festival.', 3, 1
WHERE NOT EXISTS (SELECT 1 FROM achievements WHERE title = '2nd Best Editor' AND issuer = 'LPHS Film Festival');
INSERT INTO achievements (title, category, issuer, achievement_date, description, sort_order, is_published)
SELECT '2nd Best Film', 'Film Festival', 'LPHS Film Festival', '2023', 'The film received 2nd Best Film at the LPHS Film Festival.', 4, 1
WHERE NOT EXISTS (SELECT 1 FROM achievements WHERE title = '2nd Best Film' AND issuer = 'LPHS Film Festival');
INSERT INTO achievements (title, category, issuer, achievement_date, description, sort_order, is_published)
SELECT 'Service Award', 'Award', 'Libon Private High School', '', 'Recognized with the Libon Private High School Service Award.', 5, 1
WHERE NOT EXISTS (SELECT 1 FROM achievements WHERE title = 'Service Award' AND issuer = 'Libon Private High School');
INSERT INTO achievements (title, category, issuer, achievement_date, description, sort_order, is_published)
SELECT 'Loyalty Award', 'Award', 'Libon Private High School', '', 'Recognized with the Libon Private High School Loyalty Award.', 6, 1
WHERE NOT EXISTS (SELECT 1 FROM achievements WHERE title = 'Loyalty Award' AND issuer = 'Libon Private High School');
