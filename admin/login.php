<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/layout.php';

if (!empty($_SESSION['admin_user_id'])) {
    admin_redirect('dashboard.php');
}

$pdo = database();
$hasUsers = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0;
$error = '';
$username = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    admin_verify_post();
    $username = admin_post_string('username');
    $password = admin_post_raw_string('password');
    $statement = $pdo->prepare('SELECT id, username, password FROM users WHERE username = :username LIMIT 1');
    $statement->execute(['username' => $username]);
    $user = $statement->fetch();

    if ($user !== false && password_verify($password, (string) $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_user_id'] = (int) $user['id'];
        $_SESSION['admin_username'] = (string) $user['username'];
        admin_flash_set('success', 'Welcome back.');
        admin_redirect('dashboard.php');
    }

    $error = 'The username or password is incorrect.';
}

admin_header('Admin login');
?>
<section class="auth-card">
    <p class="admin-eyebrow">SECURE ADMIN ACCESS</p>
    <h1>Welcome back.</h1>
    <p class="admin-muted">Sign in to manage your portfolio content.</p>
    <?php if ($error !== ''): ?><p class="notice-error admin-notice" role="alert"><?= e($error) ?></p><?php endif; ?>
    <form class="admin-form" method="post" action="login.php">
        <?= admin_csrf_field() ?>
        <label>Username<input name="username" autocomplete="username" required maxlength="100" value="<?= e($username) ?>"></label>
        <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
        <button class="admin-button" type="submit">Sign in</button>
    </form>
    <?php if (!$hasUsers): ?><p class="auth-footnote">First visit? <a href="setup.php">Create the first admin account</a>.</p><?php endif; ?>
</section>
<?php admin_footer(); ?>
