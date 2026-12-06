<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/layout.php';

$pdo = database();
$userCount = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$errors = [];
$username = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    admin_verify_post();
    $username = admin_post_string('username');
    $password = admin_post_raw_string('password');
    $confirmation = admin_post_raw_string('password_confirmation');

    if ((int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0) {
        admin_redirect('login.php');
    }
    if (!preg_match('/^[A-Za-z0-9._-]{3,100}$/', $username)) {
        $errors[] = 'Use a username with 3-100 letters, numbers, dots, underscores, or hyphens.';
    }
    if (strlen($password) < 12) {
        $errors[] = 'Choose a password with at least 12 characters.';
    }
    if ($password !== $confirmation) {
        $errors[] = 'The password confirmation does not match.';
    }

    if ($errors === []) {
        $statement = $pdo->prepare('INSERT INTO users (username, password) VALUES (:username, :password)');
        $statement->execute([
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]);
        session_regenerate_id(true);
        $_SESSION['admin_user_id'] = (int) $pdo->lastInsertId();
        $_SESSION['admin_username'] = $username;
        admin_flash_set('success', 'Admin account created. You are now signed in.');
        admin_redirect('dashboard.php');
    }
}

admin_header('First-time setup');
?>
<section class="auth-card">
    <p class="admin-eyebrow">FIRST-TIME SETUP</p>
    <h1>Create your admin account</h1>
    <?php if ($userCount > 0): ?>
        <p class="admin-muted">An admin account already exists. Sign in to continue.</p>
        <a class="admin-button" href="login.php">Go to login</a>
    <?php else: ?>
        <p class="admin-muted">This one-time setup is available only while there are no admin accounts.</p>
        <?php if ($errors !== []): ?><div class="notice-error admin-notice" role="alert"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
        <form class="admin-form" method="post" action="setup.php">
            <?= admin_csrf_field() ?>
            <label>Username<input name="username" autocomplete="username" required minlength="3" maxlength="100" value="<?= e($username) ?>"></label>
            <label>Password<input type="password" name="password" autocomplete="new-password" required minlength="12"></label>
            <label>Confirm password<input type="password" name="password_confirmation" autocomplete="new-password" required minlength="12"></label>
            <button class="admin-button" type="submit">Create secure account</button>
        </form>
        <p class="auth-footnote">Passwords are stored as secure hashes. Save your credentials somewhere private.</p>
    <?php endif; ?>
</section>
<?php admin_footer(); ?>
