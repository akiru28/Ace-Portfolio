<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/layout.php';
admin_require_login();

$pdo = database();
$profile = $pdo->query(
    'SELECT about_me, about_journey, about_goal, stat_projects FROM personal_info WHERE id = 1'
)->fetch();
$siteContent = $pdo->query(
    'SELECT spotify_playlist_url, about_badge, about_tagline, about_role,
            about_heading, about_heading_accent, about_description
     FROM site_content WHERE id = 1'
)->fetch();

if ($profile === false || $siteContent === false) {
    throw new RuntimeException('About section content is missing. Import database/schema.sql first.');
}

$data = array_merge($profile, $siteContent);
$errors = [];
$fields = [
    'about_heading',
    'about_heading_accent',
    'about_description',
    'about_me',
    'about_journey',
    'about_goal',
    'stat_projects',
    'about_badge',
    'about_tagline',
    'about_role',
    'spotify_playlist_url',
];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    admin_verify_post();
    foreach ($fields as $field) {
        $data[$field] = admin_post_string($field);
    }

    foreach (['about_heading', 'about_heading_accent', 'about_description', 'about_me', 'about_journey'] as $required) {
        if ($data[$required] === '') {
            $errors[] = 'Please fill in ' . str_replace('_', ' ', $required) . '.';
        }
    }

    foreach ([
        'about_heading' => 150,
        'about_heading_accent' => 150,
        'about_description' => 500,
        'stat_projects' => 30,
        'about_badge' => 100,
        'about_tagline' => 150,
        'about_role' => 100,
        'spotify_playlist_url' => 255,
    ] as $field => $maxLength) {
        if (strlen($data[$field]) > $maxLength) {
            $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' must be ' . $maxLength . ' characters or fewer.';
        }
    }

    $playlistParts = $data['spotify_playlist_url'] === '' ? false : parse_url($data['spotify_playlist_url']);
    if (
        $data['spotify_playlist_url'] !== ''
        && (
            !admin_http_url_is_valid($data['spotify_playlist_url'])
            || !is_array($playlistParts)
            || strtolower((string) ($playlistParts['scheme'] ?? '')) !== 'https'
            || strtolower((string) ($playlistParts['host'] ?? '')) !== 'open.spotify.com'
            || preg_match('#^/playlist/[A-Za-z0-9]+$#', (string) ($playlistParts['path'] ?? '')) !== 1
        )
    ) {
        $errors[] = 'Spotify playlist must be a public https://open.spotify.com/playlist/... URL, or left blank.';
    }

    if ($errors === []) {
        $pdo->beginTransaction();
        try {
            $profileStatement = $pdo->prepare(
                'UPDATE personal_info
                 SET about_me = :about_me, about_journey = :about_journey,
                     about_goal = :about_goal, stat_projects = :stat_projects
                 WHERE id = 1'
            );
            $profileStatement->execute([
                'about_me' => $data['about_me'],
                'about_journey' => $data['about_journey'],
                'about_goal' => $data['about_goal'],
                'stat_projects' => $data['stat_projects'],
            ]);

            $siteStatement = $pdo->prepare(
                'UPDATE site_content
                 SET about_heading = :about_heading,
                     about_heading_accent = :about_heading_accent,
                     about_description = :about_description,
                     about_badge = :about_badge,
                     about_tagline = :about_tagline,
                     about_role = :about_role,
                     spotify_playlist_url = :spotify_playlist_url
                 WHERE id = 1'
            );
            $siteStatement->execute([
                'about_heading' => $data['about_heading'],
                'about_heading_accent' => $data['about_heading_accent'],
                'about_description' => $data['about_description'],
                'about_badge' => $data['about_badge'],
                'about_tagline' => $data['about_tagline'],
                'about_role' => $data['about_role'],
                'spotify_playlist_url' => $data['spotify_playlist_url'],
            ]);

            $pdo->commit();
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }

        admin_flash_set('success', 'About section updated.');
        admin_redirect('manage_about.php');
    }
}

admin_header('About section');
admin_flash_message();
?>
<section class="admin-page-heading">
    <p class="admin-eyebrow">ABOUT SECTION</p>
    <h1>About content</h1>
    <p class="admin-muted">Edit the About section copy, profile-card labels, Projects statistic, and Spotify playlist shown on your portfolio.</p>
</section>
<?php if ($errors !== []): ?><div class="notice-error admin-notice" role="alert"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
<form class="admin-panel admin-form admin-content-form" method="post" action="manage_about.php">
    <?= admin_csrf_field() ?>
    <h2 class="form-section-title">Section heading</h2>
    <div class="form-grid">
        <label>Heading<textarea name="about_heading" rows="2" required maxlength="150"><?= e((string) $data['about_heading']) ?></textarea></label>
        <label>Accent heading<textarea name="about_heading_accent" rows="2" required maxlength="150"><?= e((string) $data['about_heading_accent']) ?></textarea></label>
        <label class="form-span">Short introduction<textarea name="about_description" rows="2" required maxlength="500"><?= e((string) $data['about_description']) ?></textarea></label>
    </div>
    <h2 class="form-section-title">Your story</h2>
    <div class="form-grid">
        <label class="form-span">Introduction<textarea name="about_me" rows="4" required><?= e((string) $data['about_me']) ?></textarea></label>
        <label class="form-span">Journey<textarea name="about_journey" rows="4" required><?= e((string) $data['about_journey']) ?></textarea></label>
        <label class="form-span">Goal<textarea name="about_goal" rows="3"><?= e((string) $data['about_goal']) ?></textarea></label>
    </div>
    <h2 class="form-section-title">Profile card &amp; highlights</h2>
    <div class="form-grid">
        <label>Card badge<input name="about_badge" maxlength="100" value="<?= e((string) $data['about_badge']) ?>"></label>
        <label>Card role<input name="about_role" maxlength="100" value="<?= e((string) $data['about_role']) ?>"></label>
        <label class="form-span">Card tagline<input name="about_tagline" maxlength="150" value="<?= e((string) $data['about_tagline']) ?>"></label>
        <label>Projects statistic<input name="stat_projects" maxlength="30" value="<?= e((string) $data['stat_projects']) ?>"><small>Shown alongside live certificate and experience counts.</small></label>
        <label>Spotify playlist URL<input type="url" name="spotify_playlist_url" maxlength="255" value="<?= e((string) $data['spotify_playlist_url']) ?>"><small>Leave blank to hide the playlist player.</small></label>
    </div>
    <div class="form-actions"><button class="admin-button" type="submit">Save About content</button><a class="admin-button admin-button-quiet" href="../#about" target="_blank" rel="noopener noreferrer">Preview About section</a></div>
</form>
<?php admin_footer(); ?>
