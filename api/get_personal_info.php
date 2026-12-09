<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

try {
    $pdo = database();
    $row = $pdo->query("SELECT * FROM personal_info WHERE id = 1")->fetch();

    if ($row === false) {
        jsonError(404, 'Personal info not found');
    }

    $siteContent = $pdo->query('SELECT * FROM site_content WHERE id = 1')->fetch();
    if ($siteContent === false) {
        throw new RuntimeException('Site content settings are missing.');
    }

    $socials = array_filter([
        'Facebook'  => (string) ($row['social_facebook']  ?? ''),
        'GitHub'    => (string) ($row['social_github']    ?? ''),
        'LinkedIn'  => (string) ($row['social_linkedin']  ?? ''),
        'Instagram' => (string) ($row['social_instagram'] ?? ''),
    ]);

    jsonSuccess([
        'id'             => (int) $row['id'],
        'full_name'      => (string) $row['full_name'],
        'short_name'     => (string) $row['short_name'],
        'role'           => (string) $row['professional_title'],
        'tagline'        => (string) $row['tagline'],
        'about_me'       => (string) $row['about_me'],
        'about_journey'  => (string) $row['about_journey'],
        'about_goal'     => (string) $row['about_goal'],
        'email'          => (string) $row['email'],
        'phone'          => (string) ($row['phone'] ?? ''),
        'location'       => (string) $row['address'],
        'course'         => (string) $row['course'],
        'resume'         => (string) $row['resume_path'],
        'profile_image'  => (string) $row['profile_image'],
        'about_image'    => (string) $row['about_image'],
        'photo_label'    => (string) $row['photo_label'],
        'socials'        => array_values(array_filter($socials, fn($v) => $v !== '')),
        'socials_map'    => $socials,
        'stats'          => [
            ['label' => 'Years Learning',  'value' => (string) $row['stat_years']],
            ['label' => 'Projects',        'value' => (string) $row['stat_projects']],
            ['label' => 'Technologies',    'value' => (string) $row['stat_technologies']],
        ],
        'site_content'   => [
            'availability_text' => (string) $siteContent['availability_text'],
            'hero_roles' => array_values(array_filter(array_map('trim', preg_split('/\R/u', (string) $siteContent['hero_roles']) ?: []))),
            'spotify_playlist_url' => (string) $siteContent['spotify_playlist_url'],
            'about_badge' => (string) $siteContent['about_badge'],
            'about_tagline' => (string) $siteContent['about_tagline'],
            'about_role' => (string) $siteContent['about_role'],
            'about_heading' => (string) $siteContent['about_heading'],
            'about_heading_accent' => (string) $siteContent['about_heading_accent'],
            'about_description' => (string) $siteContent['about_description'],
        ],
        'updated_at'     => (string) $row['updated_at'],
    ]);
} catch (Throwable $e) {
    jsonError(500, $e->getMessage());
}