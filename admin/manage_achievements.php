<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/layout.php';
admin_require_login();

$pdo = database();
$errors = [];
$editing = [
    'id' => '',
    'title' => '',
    'category' => '',
    'issuer' => '',
    'achievement_date' => '',
    'description' => '',
    'achievement_link' => '',
    'sort_order' => '0',
    'is_published' => '1',
];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    admin_verify_post();
    $action = admin_post_string('action');
    $idValue = admin_post_string('id');
    $id = $idValue === '' ? 0 : filter_var($idValue, FILTER_VALIDATE_INT);

    if ($id === false || $id < 0) {
        $errors[] = 'Invalid achievement record.';
    } elseif ($action === 'delete') {
        if ($id < 1) {
            $errors[] = 'Select an achievement to delete.';
        } else {
            $statement = $pdo->prepare('DELETE FROM achievements WHERE id = :id');
            $statement->execute(['id' => $id]);
            $deleted = $statement->rowCount() > 0;
            admin_flash_set($deleted ? 'success' : 'error', $deleted ? 'Achievement deleted.' : 'That achievement no longer exists.');
            admin_redirect('manage_achievements.php');
        }
    } elseif ($action === 'save') {
        $editing = [
            'id' => (string) $id,
            'title' => admin_post_string('title'),
            'category' => admin_post_string('category'),
            'issuer' => admin_post_string('issuer'),
            'achievement_date' => admin_post_string('achievement_date'),
            'description' => admin_post_string('description'),
            'achievement_link' => admin_post_string('achievement_link'),
            'sort_order' => admin_post_string('sort_order'),
            'is_published' => isset($_POST['is_published']) ? '1' : '0',
        ];
        if ($editing['title'] === '' || $editing['description'] === '') {
            $errors[] = 'Title and description are required.';
        }
        foreach ([
            'title' => 180,
            'category' => 100,
            'issuer' => 180,
            'achievement_date' => 80,
            'achievement_link' => 255,
        ] as $field => $maxLength) {
            if (strlen($editing[$field]) > $maxLength) {
                $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' must be ' . $maxLength . ' characters or fewer.';
            }
        }
        if (strlen($editing['description']) > 20000) {
            $errors[] = 'Description must be 20,000 characters or fewer.';
        }
        if (!admin_http_url_is_valid($editing['achievement_link'])) {
            $errors[] = 'Achievement link must be a valid HTTP or HTTPS URL, or left blank.';
        }
        $sortOrder = filter_var($editing['sort_order'], FILTER_VALIDATE_INT);
        if ($sortOrder === false || $sortOrder < 0 || $sortOrder > 9999) {
            $errors[] = 'Display order must be a whole number from 0 to 9999.';
        }

        if ($errors === []) {
            $duplicate = $pdo->prepare(
                'SELECT COUNT(*) FROM achievements
                 WHERE title = :title AND issuer = :issuer AND achievement_date = :achievement_date AND id <> :id'
            );
            $duplicate->execute([
                'title' => $editing['title'],
                'issuer' => $editing['issuer'],
                'achievement_date' => $editing['achievement_date'],
                'id' => $id,
            ]);
            if ((int) $duplicate->fetchColumn() > 0) {
                $errors[] = 'An achievement with the same title, issuer, and date already exists.';
            }
        }

        if ($errors === []) {
            $values = [
                'title' => $editing['title'],
                'category' => $editing['category'],
                'issuer' => $editing['issuer'],
                'achievement_date' => $editing['achievement_date'],
                'description' => $editing['description'],
                'achievement_link' => $editing['achievement_link'],
                'sort_order' => $sortOrder,
                'is_published' => (int) $editing['is_published'],
            ];
            if ($id > 0) {
                $values['id'] = $id;
                $statement = $pdo->prepare(
                    'UPDATE achievements SET title = :title, category = :category, issuer = :issuer,
                        achievement_date = :achievement_date, description = :description,
                        achievement_link = :achievement_link, sort_order = :sort_order,
                        is_published = :is_published WHERE id = :id'
                );
                $statement->execute($values);
                admin_flash_set('success', 'Achievement updated.');
            } else {
                $statement = $pdo->prepare(
                    'INSERT INTO achievements
                        (title, category, issuer, achievement_date, description, achievement_link, sort_order, is_published)
                     VALUES
                        (:title, :category, :issuer, :achievement_date, :description, :achievement_link, :sort_order, :is_published)'
                );
                $statement->execute($values);
                admin_flash_set('success', 'Achievement added.');
            }
            admin_redirect('manage_achievements.php');
        }
    } else {
        $errors[] = 'Choose a valid achievement action.';
    }
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' && isset($_GET['edit'])) {
    $editId = filter_var($_GET['edit'], FILTER_VALIDATE_INT);
    if ($editId === false || $editId < 1) {
        http_response_code(400);
        exit('Invalid achievement record.');
    }
    $statement = $pdo->prepare('SELECT * FROM achievements WHERE id = :id');
    $statement->execute(['id' => $editId]);
    $record = $statement->fetch();
    if ($record === false) {
        http_response_code(404);
        exit('Achievement not found.');
    }
    $editing = $record;
}

$items = $pdo->query('SELECT * FROM achievements ORDER BY sort_order, id')->fetchAll();
admin_header('Manage achievements');
admin_flash_message();
?>
<section class="admin-page-heading">
    <p class="admin-eyebrow">PORTFOLIO CONTENT</p>
    <h1>Achievements</h1>
    <p class="admin-muted">Add awards, recognitions, and milestones. Unpublished items stay hidden from visitors.</p>
</section>
<?php if ($errors !== []): ?><div class="notice-error admin-notice" role="alert"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
<div class="admin-management-grid">
    <section class="admin-panel">
        <p class="admin-eyebrow"><?= $editing['id'] !== '' ? 'EDIT ACHIEVEMENT' : 'ADD ACHIEVEMENT' ?></p>
        <h2><?= $editing['id'] !== '' ? 'Update achievement' : 'New achievement' ?></h2>
        <form class="admin-form" method="post" action="manage_achievements.php<?= $editing['id'] !== '' ? '?edit=' . rawurlencode((string) $editing['id']) : '' ?>">
            <?= admin_csrf_field() ?>
            <input type="hidden" name="id" value="<?= e((string) $editing['id']) ?>">
            <input type="hidden" name="action" value="save">
            <label>Title<input name="title" required maxlength="180" value="<?= e((string) $editing['title']) ?>"></label>
            <div class="form-grid">
                <label>Category<input name="category" maxlength="100" placeholder="Award, recognition, competition" value="<?= e((string) $editing['category']) ?>"></label>
                <label>Date / year<input name="achievement_date" maxlength="80" placeholder="2025" value="<?= e((string) $editing['achievement_date']) ?>"></label>
            </div>
            <label>Issuer / organization<input name="issuer" maxlength="180" value="<?= e((string) $editing['issuer']) ?>"></label>
            <label>Description<textarea name="description" rows="4" required><?= e((string) $editing['description']) ?></textarea></label>
            <label>Supporting link<input type="url" name="achievement_link" maxlength="255" value="<?= e((string) $editing['achievement_link']) ?>"></label>
            <label>Display order<input type="number" name="sort_order" min="0" max="9999" step="1" value="<?= e((string) $editing['sort_order']) ?>"></label>
            <label class="admin-checkbox"><input type="checkbox" name="is_published" value="1" <?= (string) $editing['is_published'] === '1' ? 'checked' : '' ?>> Publish on portfolio</label>
            <div class="form-actions"><button class="admin-button" type="submit"><?= $editing['id'] !== '' ? 'Save achievement' : 'Add achievement' ?></button><?php if ($editing['id'] !== ''): ?><a class="admin-button admin-button-quiet" href="manage_achievements.php">Cancel</a><?php endif; ?></div>
        </form>
    </section>
    <section class="admin-panel admin-list-panel">
        <div class="admin-list-heading"><div><p class="admin-eyebrow">ACHIEVEMENT RECORDS</p><h2><?= count($items) ?> items</h2></div></div>
        <?php if ($items === []): ?><p class="admin-empty">No achievements yet. Add one using the form.</p><?php else: ?>
            <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Achievement</th><th>Status</th><th>Actions</th></tr></thead><tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><strong><?= e((string) $item['title']) ?></strong><small><?= e(implode(' · ', array_filter([(string) $item['category'], (string) $item['issuer'], (string) $item['achievement_date']]))) ?></small></td>
                    <td><span class="admin-pill"><?= (int) $item['is_published'] === 1 ? 'Published' : 'Hidden' ?></span></td>
                    <td class="table-actions">
                        <a class="admin-text-link" href="manage_achievements.php?edit=<?= e((string) $item['id']) ?>">Edit</a>
                        <form method="post" action="manage_achievements.php" onsubmit="return confirm('Delete this achievement?');"><?= admin_csrf_field() ?><input type="hidden" name="id" value="<?= e((string) $item['id']) ?>"><input type="hidden" name="action" value="delete"><button class="admin-delete" type="submit">Delete</button></form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody></table></div>
        <?php endif; ?>
    </section>
</div>
<?php admin_footer(); ?>
