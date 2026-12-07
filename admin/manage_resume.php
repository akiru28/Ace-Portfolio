<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/layout.php';
admin_require_login();

$pdo = database();
$record = $pdo->query('SELECT * FROM resume_content WHERE id = 1')->fetch();
if ($record === false) {
    throw new RuntimeException('Resume content record is missing.');
}
$fields = ['summary', 'coursework', 'education_achievements', 'skills', 'languages', 'hobbies'];
$data = $record;
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    admin_verify_post();
    foreach ($fields as $field) {
        $data[$field] = trim(admin_post_raw_string($field));
        if (strlen($data[$field]) > 20000) {
            $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' must be 20,000 characters or fewer.';
        }
    }
    if ($data['summary'] === '') {
        $errors[] = 'Professional summary is required.';
    }

    if ($errors === []) {
        $statement = $pdo->prepare(
            'UPDATE resume_content SET summary = :summary, coursework = :coursework,
                education_achievements = :education_achievements, skills = :skills,
                languages = :languages, hobbies = :hobbies WHERE id = 1'
        );
        $statement->execute(array_intersect_key($data, array_flip($fields)));
        admin_flash_set('success', 'Resume preview content updated.');
        admin_redirect('manage_resume.php');
    }
}

admin_header('Manage resume');
admin_flash_message();
?>
<section class="admin-page-heading">
    <p class="admin-eyebrow">CAREER PROFILE</p>
    <h1>Resume content</h1>
    <p class="admin-muted">Edit the text and lists shown in the resume preview. Education/work entries come from Experience; certificates and achievements come from their own managers.</p>
</section>
<?php if ($errors !== []): ?><div class="notice-error admin-notice" role="alert"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
<form class="admin-panel admin-form" method="post" action="manage_resume.php">
    <?= admin_csrf_field() ?>
    <label>Professional summary<textarea name="summary" rows="5" required><?= e((string) $data['summary']) ?></textarea></label>
    <div class="form-grid">
        <label>Relevant coursework <small>One item per line</small><textarea name="coursework" rows="8"><?= e((string) $data['coursework']) ?></textarea></label>
        <label>Education achievements <small>One item per line</small><textarea name="education_achievements" rows="8"><?= e((string) $data['education_achievements']) ?></textarea></label>
        <label>Skills <small>One item per line</small><textarea name="skills" rows="8"><?= e((string) $data['skills']) ?></textarea></label>
        <label>Languages <small>One item per line</small><textarea name="languages" rows="8"><?= e((string) $data['languages']) ?></textarea></label>
        <label class="form-span">Hobbies &amp; interests <small>One item per line</small><textarea name="hobbies" rows="5"><?= e((string) $data['hobbies']) ?></textarea></label>
    </div>
    <div class="form-actions"><button class="admin-button" type="submit">Save resume content</button><a class="admin-button admin-button-quiet" href="../resume.php" target="_blank" rel="noopener noreferrer">Preview resume</a></div>
</form>
<?php admin_footer(); ?>
