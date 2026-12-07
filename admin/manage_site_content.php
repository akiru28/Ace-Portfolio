<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/layout.php';
admin_require_login();

$pdo = database();
$record = $pdo->query('SELECT * FROM site_content WHERE id = 1')->fetch();
if ($record === false) {
    throw new RuntimeException('Site content settings are missing.');
}
$data = $record;
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    admin_verify_post();
    $data['availability_text'] = admin_post_string('availability_text');
    $data['hero_roles'] = admin_post_raw_string('hero_roles');
    $data['spotify_playlist_url'] = admin_post_string('spotify_playlist_url');
    $data['about_badge'] = admin_post_string('about_badge');
    $data['about_tagline'] = admin_post_string('about_tagline');
    $data['about_role'] = admin_post_string('about_role');

    if (strlen($data['spotify_playlist_url']) > 255) {
        $errors[] = 'Spotify playlist URL must be 255 characters or fewer.';
    }

    $roles = array_values(array_filter(
        array_map(static fn (string $role): string => trim(strip_tags($role)), preg_split('/\R/u', $data['hero_roles']) ?: []),
        static fn (string $role): bool => $role !== ''
    ));
    if (count($roles) > 8 || array_filter($roles, static fn (string $role): bool => strlen($role) > 80) !== []) {
        $errors[] = 'Use no more than 8 rotating role lines, with up to 80 characters per line.';
    }
    $data['hero_roles'] = implode("\n", $roles);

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

    foreach (['availability_text' => 120, 'about_badge' => 100, 'about_tagline' => 150, 'about_role' => 100] as $field => $maxLength) {
        if (strlen($data[$field]) > $maxLength) {
            $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' must be ' . $maxLength . ' characters or fewer.';
        }
    }

    if ($errors === []) {
        $statement = $pdo->prepare(
            'UPDATE site_content SET availability_text = :availability_text, hero_roles = :hero_roles,
                spotify_playlist_url = :spotify_playlist_url, about_badge = :about_badge,
                about_tagline = :about_tagline, about_role = :about_role WHERE id = 1'
        );
        $statement->execute(array_intersect_key($data, array_flip([
            'availability_text', 'hero_roles', 'spotify_playlist_url', 'about_badge', 'about_tagline', 'about_role',
        ])));
        admin_flash_set('success', 'Homepage content updated.');
        admin_redirect('manage_site_content.php');
    }
}

admin_header('Homepage content');
admin_flash_message();
?>
<section class="admin-page-heading">
    <p class="admin-eyebrow">HOMEPAGE SETTINGS</p>
    <h1>Site content</h1>
    <p class="admin-muted">Manage the availability label, rotating hero text, Spotify playlist, and profile-card copy used by the React portfolio.</p>
</section>
<?php if ($errors !== []): ?><div class="notice-error admin-notice" role="alert"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
<form class="admin-panel admin-form" method="post" action="manage_site_content.php">
    <?= admin_csrf_field() ?>
    <div class="form-grid">
        <label>Availability label<input name="availability_text" maxlength="120" value="<?= e((string) $data['availability_text']) ?>"><small>Leave blank to hide the badge.</small></label>
        <label>Spotify playlist URL<input type="url" name="spotify_playlist_url" maxlength="255" value="<?= e((string) $data['spotify_playlist_url']) ?>"><small>Use a public Spotify playlist link, or leave blank to hide the player.</small></label>
        <label class="form-span">Rotating hero text <small>One item per line, up to 8</small><textarea name="hero_roles" rows="5"><?= e((string) $data['hero_roles']) ?></textarea></label>
        <label>Profile card badge<input name="about_badge" maxlength="100" value="<?= e((string) $data['about_badge']) ?>"></label>
        <label>Profile card role<input name="about_role" maxlength="100" value="<?= e((string) $data['about_role']) ?>"></label>
        <label class="form-span">Profile card tagline<input name="about_tagline" maxlength="150" value="<?= e((string) $data['about_tagline']) ?>"></label>
    </div>
    <div class="form-actions"><button class="admin-button" type="submit">Save homepage content</button><a class="admin-button admin-button-quiet" href="../" target="_blank" rel="noopener noreferrer">Preview site</a></div>
</form>
<?php admin_footer(); ?>
