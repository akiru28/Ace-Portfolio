<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/layout.php';
admin_require_login();

$pdo = database();
$errors = [];
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    admin_verify_post();
    $currentPassword = admin_post_raw_string('current_password');
    $newPassword = admin_post_raw_string('new_password');
    $confirmation = admin_post_raw_string('password_confirmation');

    $statement = $pdo->prepare('SELECT password FROM users WHERE id = :id');
    $statement->execute(['id' => (int) $_SESSION['admin_user_id']]);
    $storedHash = $statement->fetchColumn();
    if (!is_string($storedHash)) {
        $errors[] = 'The admin account could not be found. Sign out and set up the account again.';
    } elseif (!password_verify($currentPassword, $storedHash)) {
        $errors[] = 'Current password is incorrect.';
    }
    if (strlen($newPassword) < 12) {
        $errors[] = 'Choose a new password with at least 12 characters.';
    }
    if ($newPassword !== $confirmation) {
        $errors[] = 'The new password confirmation does not match.';
    }
    if ($newPassword !== '' && $newPassword === $currentPassword) {
        $errors[] = 'Choose a password different from your current password.';
    }

    if ($errors === []) {
        $update = $pdo->prepare('UPDATE users SET password = :password WHERE id = :id');
        $update->execute([
            'password' => password_hash($newPassword, PASSWORD_DEFAULT),
            'id' => (int) $_SESSION['admin_user_id'],
        ]);
        session_regenerate_id(true);
        admin_flash_set('success', 'Admin password changed successfully.');
        admin_redirect('change_password.php');
    }
}

admin_header('Change password');
admin_flash_message();
?>
<section class="admin-page-heading">
    <p class="admin-eyebrow">ACCOUNT SECURITY</p>
    <h1>Change password</h1>
    <p class="admin-muted">Use your current password to set a new one. Passwords must be at least 12 characters.</p>
</section>
<?php if ($errors !== []): ?><div class="notice-error admin-notice" role="alert"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
<section class="admin-panel admin-narrow-panel">
    <form class="admin-form" method="post" action="change_password.php">
        <?= admin_csrf_field() ?>
        <label>Current password<input type="password" name="current_password" autocomplete="current-password" required></label>
        <label>New password<input type="password" name="new_password" autocomplete="new-password" minlength="12" required></label>
        <label>Confirm new password<input type="password" name="password_confirmation" autocomplete="new-password" minlength="12" required></label>
        <button class="admin-button" type="submit">Update password</button>
    </form>
</section>
<?php admin_footer(); ?>
