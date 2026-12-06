<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

$pdo = database();
$personalInfo = $pdo->query('SELECT * FROM personal_info WHERE id = 1')->fetch();

if ($personalInfo === false) {
    throw new RuntimeException('Portfolio personal information is missing. Import database/schema.sql first.');
}

$site = [
    'name' => (string) $personalInfo['full_name'],
    'short_name' => (string) $personalInfo['short_name'],
    'role' => (string) $personalInfo['professional_title'],
    'tagline' => (string) $personalInfo['tagline'],
    'email' => (string) $personalInfo['email'],
    'phone' => (string) ($personalInfo['phone'] ?? ''),
    'location' => (string) $personalInfo['address'],
    'course' => (string) $personalInfo['course'],
    'resume' => (string) $personalInfo['resume_path'],
    'hero_image' => (string) $personalInfo['profile_image'],
    'about_image' => (string) $personalInfo['about_image'],
    'photo_label' => (string) $personalInfo['photo_label'],
    'socials' => array_filter([
        'Facebook' => (string) $personalInfo['social_facebook'],
        'GitHub' => (string) $personalInfo['social_github'],
        'LinkedIn' => (string) $personalInfo['social_linkedin'],
        'Instagram' => (string) $personalInfo['social_instagram'],
    ]),
];

$navLinks = [
    ['href' => 'index.php#home', 'label' => 'Home'],
    ['href' => 'index.php#about', 'label' => 'About'],
    ['href' => 'index.php#skills', 'label' => 'Skills'],
    ['href' => 'projects.php', 'label' => 'Projects'],
    ['href' => 'index.php#experience', 'label' => 'Journey'],
    ['href' => 'index.php#services', 'label' => 'Services'],
    ['href' => 'contact.php', 'label' => 'Contact'],
];

$aboutContent = [
    'intro' => (string) $personalInfo['about_me'],
    'journey' => (string) $personalInfo['about_journey'],
    'goal' => (string) $personalInfo['about_goal'],
];

$aboutStats = [
    ['label' => 'Years Learning', 'value' => (string) $personalInfo['stat_years']],
    ['label' => 'Projects Completed', 'value' => (string) $personalInfo['stat_projects']],
    ['label' => 'Technologies', 'value' => (string) $personalInfo['stat_technologies']],
];

$skillGroups = [];
$skills = $pdo->query(
    "SELECT skill_name, category FROM skills
     ORDER BY CASE category
        WHEN 'Frontend' THEN 1
        WHEN 'Backend' THEN 2
        WHEN 'Database' THEN 3
        WHEN 'Tools' THEN 4
        ELSE 5
     END, category ASC, sort_order ASC, skill_name ASC"
)->fetchAll();

foreach ($skills as $skill) {
    $category = (string) $skill['category'];
    $skillGroups[$category][] = ['name' => (string) $skill['skill_name']];
}

$projectRows = $pdo->query(
    'SELECT project_title, project_description, project_category, technologies, project_image, github_url, demo_url
     FROM projects
     ORDER BY sort_order ASC, id ASC'
)->fetchAll();

$projects = array_map(static function (array $project): array {
    $tags = array_filter(array_map('trim', explode(',', (string) $project['technologies'])));

    return [
        'title' => (string) $project['project_title'],
        'description' => (string) $project['project_description'],
        'category' => (string) $project['project_category'],
        'image' => (string) $project['project_image'],
        'tags' => array_values($tags),
        'github' => (string) $project['github_url'],
        'demo' => (string) $project['demo_url'],
    ];
}, $projectRows);

$experienceRows = $pdo->query(
    'SELECT period, title, organization, description, entry_type
     FROM experience
     ORDER BY sort_order ASC, id ASC'
)->fetchAll();

$timeline = array_map(static fn (array $item): array => [
    'year' => (string) $item['period'],
    'title' => (string) $item['title'],
    'organization' => (string) $item['organization'],
    'description' => (string) $item['description'],
    'type' => (string) $item['entry_type'],
], $experienceRows);

$workExperience = array_values(array_filter(
    $experienceRows,
    static fn (array $item): bool => $item['entry_type'] === 'experience'
));

$services = [
    ['icon' => 'code', 'title' => 'Web Development', 'description' => 'Full-stack web apps with modern frameworks.'],
    ['icon' => 'design', 'title' => 'UI/UX Design', 'description' => 'Clear, accessible interfaces shaped around real needs.'],
    ['icon' => 'frontend', 'title' => 'Frontend Development', 'description' => 'Pixel-focused interfaces with thoughtful interactions.'],
    ['icon' => 'responsive', 'title' => 'Responsive Design', 'description' => 'Layouts that adapt across desktop, tablet, and mobile.'],
];
