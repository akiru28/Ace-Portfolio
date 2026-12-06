<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/layout.php';
admin_require_login();

$pdo = database();
$errors = [];
$editing = [
    'id' => '',
    'skill_name' => '',
    'category' => '',
    'proficiency' => '',
    'description' => '',
    'sort_order' => '0',
];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    admin_verify_post();
    $action = admin_post_string('action');
    $idValue = admin_post_string('id');
    $id = $idValue === '' ? 0 : filter_var($idValue, FILTER_VALIDATE_INT);

    if ($id === false || $id < 0) {
        $errors[] = 'Invalid skill record.';
    } elseif ($action === 'delete') {
        if ($id < 1) {
            $errors[] = 'Select a skill to delete.';
        } else {
            $statement = $pdo->prepare('DELETE FROM skills WHERE id = :id');
            $statement->execute(['id' => $id]);
            admin_flash_set($statement->rowCount() > 0 ? 'success' : 'error', $statement->rowCount() > 0 ? 'Skill deleted.' : 'That skill no longer exists.');
            admin_redirect('manage_skills.php');
        }
    } elseif ($action === 'save') {
        $editing = [
            'id' => (string) $id,
            'skill_name' => admin_post_string('skill_name'),
            'category' => admin_post_string('category'),
            'proficiency' => admin_post_string('proficiency'),
            'description' => admin_post_string('description'),
            'sort_order' => admin_post_string('sort_order'),
        ];
        if ($editing['skill_name'] === '' || $editing['category'] === '') {
            $errors[] = 'Skill name and category are required.';
        }
        $proficiency = null;
        if ($editing['proficiency'] !== '') {
            $proficiency = filter_var($editing['proficiency'], FILTER_VALIDATE_INT);
            if ($proficiency === false || $proficiency < 1 || $proficiency > 100) {
                $errors[] = 'Optional proficiency must be a whole number from 1 to 100.';
            }
        }
        $sortOrder = filter_var($editing['sort_order'], FILTER_VALIDATE_INT);
        if ($sortOrder === false || $sortOrder < 0 || $sortOrder > 9999) {
            $errors[] = 'Display order must be a whole number from 0 to 9999.';
        }

        if ($errors === []) {
            $duplicate = $pdo->prepare(
                'SELECT COUNT(*) FROM skills WHERE skill_name = :name AND category = :category AND id <> :id'
            );
            $duplicate->execute([
                'name' => $editing['skill_name'],
                'category' => $editing['category'],
                'id' => $id,
            ]);
            if ((int) $duplicate->fetchColumn() > 0) {
                $errors[] = 'That skill already exists in this category.';
            }
        }

        if ($errors === []) {
            $values = [
                'skill_name' => $editing['skill_name'],
                'category' => $editing['category'],
                'proficiency' => $proficiency,
                'description' => $editing['description'] !== '' ? $editing['description'] : null,
                'sort_order' => $sortOrder,
            ];
            if ($id > 0) {
                $values['id'] = $id;
                $statement = $pdo->prepare(
                    'UPDATE skills SET skill_name = :skill_name, category = :category,
                        proficiency = :proficiency, description = :description, sort_order = :sort_order
                     WHERE id = :id'
                );
                $statement->execute($values);
                admin_flash_set('success', 'Skill updated.');
            } else {
                $statement = $pdo->prepare(
                    'INSERT INTO skills (skill_name, category, proficiency, description, sort_order)
                     VALUES (:skill_name, :category, :proficiency, :description, :sort_order)'
                );
                $statement->execute($values);
                admin_flash_set('success', 'Skill added.');
            }
            admin_redirect('manage_skills.php');
        }
    } else {
        $errors[] = 'Choose a valid skill action.';
    }
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' && isset($_GET['edit'])) {
    $editId = filter_var($_GET['edit'], FILTER_VALIDATE_INT);
    if ($editId === false || $editId < 1) {
        http_response_code(400);
        exit('Invalid skill record.');
    }
    $statement = $pdo->prepare('SELECT id, skill_name, category, proficiency, description, sort_order FROM skills WHERE id = :id');
    $statement->execute(['id' => $editId]);
    $record = $statement->fetch();
    if ($record === false) {
        http_response_code(404);
        exit('Skill not found.');
    }
    $editing = $record;
}

$skills = $pdo->query('SELECT id, skill_name, category, proficiency, description, sort_order FROM skills ORDER BY sort_order, category, skill_name')->fetchAll();
admin_header('Manage skills');
admin_flash_message();
?>
<section class="admin-page-heading">
    <p class="admin-eyebrow">PORTFOLIO CONTENT</p>
    <h1>Tech stack &amp; expertise</h1>
    <p class="admin-muted">Organize skills into categories. Proficiency is optional and is never shown on the public site.</p>
</section>
<?php if ($errors !== []): ?><div class="notice-error admin-notice" role="alert"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
<div class="admin-management-grid">
    <section class="admin-panel">
        <p class="admin-eyebrow"><?= $editing['id'] !== '' ? 'EDIT SKILL' : 'ADD SKILL' ?></p>
        <h2><?= $editing['id'] !== '' ? 'Update skill' : 'New skill' ?></h2>
        <form class="admin-form" method="post" action="manage_skills.php<?= $editing['id'] !== '' ? '?edit=' . rawurlencode((string) $editing['id']) : '' ?>">
            <?= admin_csrf_field() ?>
            <input type="hidden" name="id" value="<?= e((string) $editing['id']) ?>">
            <input type="hidden" name="action" value="save">
            <label>Skill name<input name="skill_name" required maxlength="150" value="<?= e((string) $editing['skill_name']) ?>"></label>
            <label>Category<input name="category" required maxlength="150" placeholder="Frontend, Backend, Database..." value="<?= e((string) $editing['category']) ?>"></label>
            <label>Proficiency (optional)<input type="number" name="proficiency" min="1" max="100" step="1" value="<?= e((string) ($editing['proficiency'] ?? '')) ?>"><small>Stored only for reference; no percentage appears publicly.</small></label>
            <label>Description<input name="description" value="<?= e((string) ($editing['description'] ?? '')) ?>"></label>
            <label>Display order<input type="number" name="sort_order" min="0" max="9999" step="1" value="<?= e((string) $editing['sort_order']) ?>"></label>
            <div class="form-actions"><button class="admin-button" type="submit"><?= $editing['id'] !== '' ? 'Save skill' : 'Add skill' ?></button><?php if ($editing['id'] !== ''): ?><a class="admin-button admin-button-quiet" href="manage_skills.php">Cancel</a><?php endif; ?></div>
        </form>
    </section>
    <section class="admin-panel admin-list-panel">
        <div class="admin-list-heading"><div><p class="admin-eyebrow">CURRENT SKILLS</p><h2><?= count($skills) ?> skills</h2></div></div>
        <?php if ($skills === []): ?><p class="admin-empty">No skills added yet.</p><?php else: ?>
            <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Skill</th><th>Category</th><th>Actions</th></tr></thead><tbody>
            <?php foreach ($skills as $skill): ?>
                <tr><td><strong><?= e((string) $skill['skill_name']) ?></strong></td><td><span class="admin-pill"><?= e((string) $skill['category']) ?></span></td><td class="table-actions">
                    <a class="admin-text-link" href="manage_skills.php?edit=<?= e((string) $skill['id']) ?>">Edit</a>
                    <form method="post" action="manage_skills.php" onsubmit="return confirm('Delete this skill?');"><?= admin_csrf_field() ?><input type="hidden" name="id" value="<?= e((string) $skill['id']) ?>"><input type="hidden" name="action" value="delete"><button class="admin-delete" type="submit">Delete</button></form>
                </td></tr>
            <?php endforeach; ?>
            </tbody></table></div>
        <?php endif; ?>
    </section>
</div>
<?php admin_footer(); ?>
