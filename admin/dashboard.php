<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/layout.php';
admin_require_login();

$pdo = database();
$counts = [
    'skills' => (int) $pdo->query('SELECT COUNT(*) FROM skills')->fetchColumn(),
    'projects' => (int) $pdo->query('SELECT COUNT(*) FROM projects')->fetchColumn(),
    'activities' => (int) $pdo->query('SELECT COUNT(*) FROM activities')->fetchColumn(),
    'experience' => (int) $pdo->query('SELECT COUNT(*) FROM experience')->fetchColumn(),
    'certificates' => (int) $pdo->query('SELECT COUNT(*) FROM certificates')->fetchColumn(),
    'achievements' => (int) $pdo->query('SELECT COUNT(*) FROM achievements')->fetchColumn(),
    'unread_messages' => (int) $pdo->query('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0')->fetchColumn(),
    'pending_comments' => (int) $pdo->query('SELECT COUNT(*) FROM comments WHERE is_approved = 0')->fetchColumn(),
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
    <article class="admin-stat"><span>ACTIVITIES</span><strong><?= e((string) $counts['activities']) ?></strong><a href="manage_activities.php">Manage activities →</a></article>
    <article class="admin-stat"><span>EXPERIENCE</span><strong><?= e((string) $counts['experience']) ?></strong><a href="manage_experience.php">Manage journey →</a></article>
    <article class="admin-stat"><span>CERTIFICATES</span><strong><?= e((string) $counts['certificates']) ?></strong><a href="manage_certificates.php">Manage certificates →</a></article>
    <article class="admin-stat"><span>ACHIEVEMENTS</span><strong><?= e((string) $counts['achievements']) ?></strong><a href="manage_achievements.php">Manage achievements →</a></article>
    <article class="admin-stat"><span>UNREAD MESSAGES</span><strong><?= e((string) $counts['unread_messages']) ?></strong><a href="manage_contact_messages.php">Open contact inbox →</a></article>
    <article class="admin-stat"><span>PENDING GUESTBOOK</span><strong><?= e((string) $counts['pending_comments']) ?></strong><a href="manage_comments.php">Review messages →</a></article>
</section>
<section class="admin-panel">
    <div><p class="admin-eyebrow">QUICK START</p><h2>Keep your portfolio current</h2><p class="admin-muted">Profile, About, homepage, resume, achievements, and guestbook content can now be managed here.</p></div>
    <div class="form-actions"><a class="admin-button" href="manage_about.php">Edit About section</a><a class="admin-button admin-button-quiet" href="manage_resume.php">Edit resume</a><a class="admin-button admin-button-quiet" href="manage_site_content.php">Edit homepage</a></div>
</section>
<?php admin_footer(); ?>
