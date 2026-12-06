<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/layout.php';
admin_require_login();

$pdo = database();
$counts = [
    'skills' => (int) $pdo->query('SELECT COUNT(*) FROM skills')->fetchColumn(),
    'projects' => (int) $pdo->query('SELECT COUNT(*) FROM projects')->fetchColumn(),
    'experience' => (int) $pdo->query('SELECT COUNT(*) FROM experience')->fetchColumn(),
    'certificates' => (int) $pdo->query('SELECT COUNT(*) FROM certificates')->fetchColumn(),
];

admin_header('Dashboard');
admin_flash_message();
?>
<section class="admin-page-heading">
    <p class="admin-eyebrow">CONTENT OVERVIEW</p>
    <h1>Good to see you, <?= e((string) ($_SESSION['admin_username'] ?? 'Admin')) ?>.</h1>
    <p class="admin-muted">Manage the information visitors see on your portfolio.</p>
</section>
<section class="admin-stats">
    <article class="admin-stat"><span>PROFILE</span><strong>01</strong><a href="manage_personal_info.php">Edit personal information →</a></article>
    <article class="admin-stat"><span>SKILLS</span><strong><?= e((string) $counts['skills']) ?></strong><a href="manage_skills.php">Manage tech stack →</a></article>
    <article class="admin-stat"><span>PROJECTS</span><strong><?= e((string) $counts['projects']) ?></strong><a href="manage_projects.php">Manage projects →</a></article>
    <article class="admin-stat"><span>EXPERIENCE</span><strong><?= e((string) $counts['experience']) ?></strong><a href="manage_experience.php">Manage journey →</a></article>
    <article class="admin-stat"><span>CERTIFICATES</span><strong><?= e((string) $counts['certificates']) ?></strong><a href="manage_certificates.php">Manage certificates →</a></article>
</section>
<section class="admin-panel">
    <div><p class="admin-eyebrow">QUICK START</p><h2>Keep your portfolio current</h2><p class="admin-muted">Edits are saved to the database and appear on the public site immediately.</p></div>
    <a class="admin-button" href="manage_personal_info.php">Edit profile</a>
</section>
<?php admin_footer(); ?>
