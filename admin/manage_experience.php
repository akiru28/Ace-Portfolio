<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/layout.php';
admin_require_login();

$pdo = database();
$errors = [];
$editing = [
    'id' => '',
    'title' => '',
    'organization' => '',
    'description' => '',
    'period' => '',
    'entry_type' => 'milestone',
    'sort_order' => '0',
];
$entryTypes = ['experience', 'education', 'milestone'];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    admin_verify_post();
    $action = admin_post_string('action');
    $idValue = admin_post_string('id');
    $id = $idValue === '' ? 0 : filter_var($idValue, FILTER_VALIDATE_INT);

    if ($id === false || $id < 0) {
        $errors[] = 'Invalid experience record.';
    } elseif ($action === 'delete') {
        if ($id < 1) {
            $errors[] = 'Select an item to delete.';
        } else {
            $statement = $pdo->prepare('DELETE FROM experience WHERE id = :id');
            $statement->execute(['id' => $id]);
            $deleted = $statement->rowCount() > 0;
            admin_flash_set($deleted ? 'success' : 'error', $deleted ? 'Journey item deleted.' : 'That item no longer exists.');
            admin_redirect('manage_experience.php');
        }
    } elseif ($action === 'save') {
        $editing = [
            'id' => (string) $id,
            'title' => admin_post_string('title'),
            'organization' => admin_post_string('organization'),
            'description' => admin_post_string('description'),
            'period' => admin_post_string('period'),
            'entry_type' => admin_post_string('entry_type'),
            'sort_order' => admin_post_string('sort_order'),
        ];
        if ($editing['title'] === '' || $editing['description'] === '' || $editing['period'] === '') {
            $errors[] = 'Title, description, and date or period are required.';
        }
        if (!in_array($editing['entry_type'], $entryTypes, true)) {
            $errors[] = 'Choose a valid item type.';
        }
        $sortOrder = filter_var($editing['sort_order'], FILTER_VALIDATE_INT);
        if ($sortOrder === false || $sortOrder < 0 || $sortOrder > 9999) {
            $errors[] = 'Display order must be a whole number from 0 to 9999.';
        }

        if ($errors === []) {
            $duplicate = $pdo->prepare('SELECT COUNT(*) FROM experience WHERE title = :title AND period = :period AND id <> :id');
            $duplicate->execute(['title' => $editing['title'], 'period' => $editing['period'], 'id' => $id]);
            if ((int) $duplicate->fetchColumn() > 0) {
                $errors[] = 'An item with that title and period already exists.';
            }
        }

        if ($errors === []) {
            $values = [
                'title' => $editing['title'],
                'organization' => $editing['organization'],
                'description' => $editing['description'],
                'period' => $editing['period'],
                'entry_type' => $editing['entry_type'],
                'sort_order' => $sortOrder,
            ];
            if ($id > 0) {
                $values['id'] = $id;
                $statement = $pdo->prepare(
                    'UPDATE experience SET title = :title, organization = :organization,
                        description = :description, period = :period, entry_type = :entry_type,
                        sort_order = :sort_order WHERE id = :id'
                );
                $statement->execute($values);
                admin_flash_set('success', 'Journey item updated.');
            } else {
                $statement = $pdo->prepare(
                    'INSERT INTO experience (title, organization, description, period, entry_type, sort_order)
                     VALUES (:title, :organization, :description, :period, :entry_type, :sort_order)'
                );
                $statement->execute($values);
                admin_flash_set('success', 'Journey item added.');
            }
            admin_redirect('manage_experience.php');
        }
    } else {
        $errors[] = 'Choose a valid action.';
    }
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' && isset($_GET['edit'])) {
    $editId = filter_var($_GET['edit'], FILTER_VALIDATE_INT);
    if ($editId === false || $editId < 1) {
        http_response_code(400);
        exit('Invalid experience record.');
    }
    $statement = $pdo->prepare('SELECT id, title, organization, description, period, entry_type, sort_order FROM experience WHERE id = :id');
    $statement->execute(['id' => $editId]);
    $record = $statement->fetch();
    if ($record === false) {
        http_response_code(404);
        exit('Experience item not found.');
    }
    $editing = $record;
}

$items = $pdo->query('SELECT id, title, organization, description, period, entry_type, sort_order FROM experience ORDER BY sort_order, id')->fetchAll();
admin_header('Manage experience');
admin_flash_message();
?>
<section class="admin-page-heading">
    <p class="admin-eyebrow">PORTFOLIO CONTENT</p>
    <h1>Experience &amp; journey</h1>
    <p class="admin-muted">Manage the education, work, and development milestones displayed on your site.</p>
</section>
<?php if ($errors !== []): ?><div class="notice-error admin-notice" role="alert"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
<div class="admin-management-grid">
    <section class="admin-panel">
        <p class="admin-eyebrow"><?= $editing['id'] !== '' ? 'EDIT ITEM' : 'ADD ITEM' ?></p>
        <h2><?= $editing['id'] !== '' ? 'Update journey item' : 'New journey item' ?></h2>
        <form class="admin-form" method="post" action="manage_experience.php<?= $editing['id'] !== '' ? '?edit=' . rawurlencode((string) $editing['id']) : '' ?>">
            <?= admin_csrf_field() ?>
            <input type="hidden" name="id" value="<?= e((string) $editing['id']) ?>">
            <input type="hidden" name="action" value="save">
            <label>Title<input name="title" required maxlength="180" value="<?= e((string) $editing['title']) ?>"></label>
            <label>Organization / school<input name="organization" maxlength="180" value="<?= e((string) $editing['organization']) ?>"></label>
            <label>Description<textarea name="description" rows="4" required><?= e((string) $editing['description']) ?></textarea></label>
            <label>Date or period<input name="period" required maxlength="80" placeholder="2024 or 2024–2026" value="<?= e((string) $editing['period']) ?>"></label>
            <label>Type<select name="entry_type" required><?php foreach ($entryTypes as $type): ?><option value="<?= e($type) ?>" <?= $editing['entry_type'] === $type ? 'selected' : '' ?>><?= e(ucfirst($type)) ?></option><?php endforeach; ?></select></label>
            <label>Display order<input type="number" name="sort_order" min="0" max="9999" step="1" value="<?= e((string) $editing['sort_order']) ?>"></label>
            <div class="form-actions"><button class="admin-button" type="submit"><?= $editing['id'] !== '' ? 'Save item' : 'Add item' ?></button><?php if ($editing['id'] !== ''): ?><a class="admin-button admin-button-quiet" href="manage_experience.php">Cancel</a><?php endif; ?></div>
        </form>
    </section>
    <section class="admin-panel admin-list-panel">
        <div class="admin-list-heading"><div><p class="admin-eyebrow">CURRENT JOURNEY</p><h2><?= count($items) ?> items</h2></div></div>
        <?php if ($items === []): ?><p class="admin-empty">No journey items added yet.</p><?php else: ?>
            <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Item</th><th>Period</th><th>Actions</th></tr></thead><tbody>
            <?php foreach ($items as $item): ?>
                <tr><td><strong><?= e((string) $item['title']) ?></strong><small><?= e((string) $item['organization']) ?></small></td><td><span class="admin-pill"><?= e((string) $item['period']) ?></span></td><td class="table-actions">
                    <a class="admin-text-link" href="manage_experience.php?edit=<?= e((string) $item['id']) ?>">Edit</a>
                    <form method="post" action="manage_experience.php" onsubmit="return confirm('Delete this journey item?');"><?= admin_csrf_field() ?><input type="hidden" name="id" value="<?= e((string) $item['id']) ?>"><input type="hidden" name="action" value="delete"><button class="admin-delete" type="submit">Delete</button></form>
                </td></tr>
            <?php endforeach; ?>
            </tbody></table></div>
        <?php endif; ?>
    </section>
</div>
<?php admin_footer(); ?>
