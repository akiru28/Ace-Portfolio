<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/layout.php';
admin_require_login();

$pdo = database();
$errors = [];
$editing = [
    'id' => '',
    'title' => '',
    'description' => '',
    'activity_file' => '',
    'sort_order' => '0',
    'is_published' => '1',
];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    admin_verify_post();
    $action = admin_post_string('action');
    $idValue = admin_post_string('id');
    $id = $idValue === '' ? 0 : filter_var($idValue, FILTER_VALIDATE_INT);

    if ($id === false || $id < 0) {
        $errors[] = 'Invalid activity record.';
    } elseif ($action === 'delete') {
        if ($id < 1) {
            $errors[] = 'Select an activity to delete.';
        } else {
            $statement = $pdo->prepare('SELECT activity_file FROM activities WHERE id = :id');
            $statement->execute(['id' => $id]);
            $activityFile = $statement->fetchColumn();
            if ($activityFile === false) {
                admin_flash_set('error', 'That activity no longer exists.');
            } else {
                $delete = $pdo->prepare('DELETE FROM activities WHERE id = :id');
                $delete->execute(['id' => $id]);
                $cleanupFailed = false;
                if (
                    is_string($activityFile)
                    && admin_activity_file_is_valid($activityFile)
                    && !admin_cloudinary_asset_is_valid($activityFile, 'raw')
                    && !unlink(dirname(__DIR__) . '/' . $activityFile)
                ) {
                    $cleanupFailed = true;
                }
                admin_flash_set(
                    $cleanupFailed ? 'error' : 'success',
                    $cleanupFailed
                        ? 'Activity deleted, but its local ZIP could not be removed.'
                        : 'Activity deleted.'
                );
            }
            admin_redirect('manage_activities.php');
        }
    } elseif ($action === 'save') {
        $existing = null;
        if ($id > 0) {
            $statement = $pdo->prepare(
                'SELECT id, title, description, activity_file, sort_order, is_published
                 FROM activities WHERE id = :id'
            );
            $statement->execute(['id' => $id]);
            $existing = $statement->fetch();
            if ($existing === false) {
                $errors[] = 'That activity no longer exists.';
            }
        }

        $editing = [
            'id' => (string) $id,
            'title' => admin_post_string('title'),
            'description' => admin_post_raw_string('description'),
            'activity_file' => is_array($existing) ? (string) $existing['activity_file'] : '',
            'sort_order' => admin_post_string('sort_order'),
            'is_published' => admin_post_string('is_published') === '1' ? '1' : '0',
        ];
        $sortOrder = filter_var($editing['sort_order'], FILTER_VALIDATE_INT);
        if ($editing['title'] === '') {
            $errors[] = 'Activity title is required.';
        }
        if (mb_strlen($editing['title']) > 180) {
            $errors[] = 'Activity title must be 180 characters or fewer.';
        }
        if (mb_strlen($editing['description']) > 10000) {
            $errors[] = 'Activity description must be 10,000 characters or fewer.';
        }
        if ($sortOrder === false || $sortOrder < 0 || $sortOrder > 9999) {
            $errors[] = 'Display order must be a whole number from 0 to 9999.';
        }

        $upload = $_FILES['activity_upload'] ?? null;
        $hasUpload = is_array($upload)
            && ($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
        if ($hasUpload) {
            if (($upload['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
                $errors[] = 'The activity ZIP could not be uploaded. Check the server upload limits and try again.';
            } elseif (($upload['size'] ?? 0) > 25 * 1024 * 1024) {
                $errors[] = 'Activity ZIP files must be 25 MB or smaller.';
            } else {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file((string) $upload['tmp_name']);
                $signature = file_get_contents((string) $upload['tmp_name'], false, null, 0, 4);
                $validMime = in_array($mime, ['application/zip', 'application/x-zip-compressed', 'application/octet-stream'], true);
                $validSignature = is_string($signature)
                    && in_array($signature, ["PK\x03\x04", "PK\x05\x06", "PK\x07\x08"], true);
                if (strtolower(pathinfo((string) $upload['name'], PATHINFO_EXTENSION)) !== 'zip' || !$validMime || !$validSignature) {
                    $errors[] = 'Upload a valid ZIP archive.';
                }
            }
        } elseif ($id === 0) {
            $errors[] = 'Choose a ZIP archive for the new activity.';
        }

        if ($errors === []) {
            if ($hasUpload && upload_storage_uses_cloudinary()) {
                try {
                    $editing['activity_file'] = upload_asset_to_cloudinary(
                        (string) $upload['tmp_name'],
                        'portfolio/activities',
                        'raw',
                        'zip'
                    );
                } catch (RuntimeException $exception) {
                    $errors[] = $exception->getMessage();
                }
            } elseif ($hasUpload) {
                $uploadDir = dirname(__DIR__) . '/assets/Activities';
                $fileName = 'activity-' . bin2hex(random_bytes(8)) . '.zip';
                if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
                    $errors[] = 'The activity upload folder could not be created.';
                } elseif (!move_uploaded_file((string) $upload['tmp_name'], $uploadDir . DIRECTORY_SEPARATOR . $fileName)) {
                    $errors[] = 'The uploaded activity ZIP could not be saved.';
                } else {
                    $editing['activity_file'] = 'assets/Activities/' . $fileName;
                }
            }
        }

        if ($errors === [] && !admin_activity_file_is_valid($editing['activity_file'])) {
            $errors[] = 'The activity ZIP must point to an existing ZIP in assets/Activities or a valid Cloudinary raw ZIP.';
        }

        if ($errors === []) {
            $duplicate = $pdo->prepare(
                'SELECT COUNT(*) FROM activities WHERE activity_file = :file AND id <> :id'
            );
            $duplicate->execute(['file' => $editing['activity_file'], 'id' => $id]);
            if ((int) $duplicate->fetchColumn() > 0) {
                $errors[] = 'That ZIP archive is already assigned to another activity.';
            }
        }

        if ($errors === []) {
            $values = [
                'title' => $editing['title'],
                'description' => trim($editing['description']),
                'activity_file' => $editing['activity_file'],
                'sort_order' => $sortOrder,
                'is_published' => (int) $editing['is_published'],
            ];
            if ($id > 0) {
                $values['id'] = $id;
                $statement = $pdo->prepare(
                    'UPDATE activities
                     SET title = :title, description = :description, activity_file = :activity_file,
                         sort_order = :sort_order, is_published = :is_published
                     WHERE id = :id'
                );
                $statement->execute($values);
                admin_flash_set('success', 'Activity updated.');
            } else {
                $statement = $pdo->prepare(
                    'INSERT INTO activities (title, description, activity_file, sort_order, is_published)
                     VALUES (:title, :description, :activity_file, :sort_order, :is_published)'
                );
                $statement->execute($values);
                admin_flash_set('success', 'Activity added.');
            }
            admin_redirect('manage_activities.php');
        }
    } else {
        $errors[] = 'Choose a valid activity action.';
    }
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' && isset($_GET['edit'])) {
    $editId = filter_var($_GET['edit'], FILTER_VALIDATE_INT);
    if ($editId === false || $editId < 1) {
        http_response_code(400);
        exit('Invalid activity record.');
    }
    $statement = $pdo->prepare(
        'SELECT id, title, description, activity_file, sort_order, is_published
         FROM activities WHERE id = :id'
    );
    $statement->execute(['id' => $editId]);
    $record = $statement->fetch();
    if ($record === false) {
        http_response_code(404);
        exit('Activity not found.');
    }
    $editing = $record;
}

$activities = $pdo->query(
    'SELECT id, title, description, activity_file, sort_order, is_published
     FROM activities
     ORDER BY sort_order, id'
)->fetchAll();

admin_header('Manage activities');
admin_flash_message();
?>
<section class="admin-page-heading">
    <p class="admin-eyebrow">PORTFOLIO CONTENT</p>
    <h1>Activities</h1>
    <p class="admin-muted">Upload ZIP archives, edit their details, and choose which activities appear in the public portfolio.</p>
</section>
<?php if ($errors !== []): ?><div class="notice-error admin-notice" role="alert"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
<div class="admin-management-grid">
    <section class="admin-panel">
        <p class="admin-eyebrow"><?= $editing['id'] !== '' ? 'EDIT ACTIVITY' : 'ADD ACTIVITY' ?></p>
        <h2><?= $editing['id'] !== '' ? 'Update activity' : 'New activity' ?></h2>
        <form class="admin-form" method="post" action="manage_activities.php<?= $editing['id'] !== '' ? '?edit=' . rawurlencode((string) $editing['id']) : '' ?>" enctype="multipart/form-data">
            <?= admin_csrf_field() ?>
            <input type="hidden" name="id" value="<?= e((string) $editing['id']) ?>">
            <input type="hidden" name="action" value="save">
            <label>Activity title<input name="title" required maxlength="180" value="<?= e((string) $editing['title']) ?>"></label>
            <label>Description<textarea name="description" rows="4" maxlength="10000"><?= e((string) $editing['description']) ?></textarea></label>
            <?php if ($editing['activity_file'] !== '' && admin_activity_file_is_valid((string) $editing['activity_file'])): ?>
                <p class="admin-muted">Current ZIP: <a class="admin-text-link" href="<?= e(admin_asset_href((string) $editing['activity_file'])) ?>" target="_blank" rel="noopener noreferrer">Download current archive</a></p>
            <?php endif; ?>
            <label>Activity ZIP<input type="file" name="activity_upload" accept=".zip,application/zip"><small>ZIP archives only, maximum 25 MB. <?= $editing['id'] !== '' ? 'Leave blank to keep the current archive.' : 'Required for new activities.' ?></small></label>
            <label>Display order<input type="number" name="sort_order" min="0" max="9999" step="1" value="<?= e((string) $editing['sort_order']) ?>"></label>
            <label class="admin-checkbox"><input type="checkbox" name="is_published" value="1" <?= (string) $editing['is_published'] === '1' ? 'checked' : '' ?>> Show this activity on the public portfolio</label>
            <div class="form-actions"><button class="admin-button" type="submit"><?= $editing['id'] !== '' ? 'Save activity' : 'Add activity' ?></button><?php if ($editing['id'] !== ''): ?><a class="admin-button admin-button-quiet" href="manage_activities.php">Cancel</a><?php endif; ?></div>
        </form>
    </section>
    <section class="admin-panel admin-list-panel">
        <div class="admin-list-heading"><div><p class="admin-eyebrow">CURRENT ACTIVITIES</p><h2><?= count($activities) ?> activities</h2></div></div>
        <?php if ($activities === []): ?><p class="admin-empty">No activities added yet.</p><?php else: ?>
            <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Activity</th><th>Status</th><th>Actions</th></tr></thead><tbody>
            <?php foreach ($activities as $activity): ?>
                <tr><td><strong><?= e((string) $activity['title']) ?></strong><small><?= e((string) $activity['activity_file']) ?></small></td><td><span class="admin-pill"><?= (int) $activity['is_published'] === 1 ? 'Published' : 'Hidden' ?></span></td><td class="table-actions">
                    <a class="admin-text-link" href="<?= e(admin_asset_href((string) $activity['activity_file'])) ?>" target="_blank" rel="noopener noreferrer">Download</a>
                    <a class="admin-text-link" href="manage_activities.php?edit=<?= e((string) $activity['id']) ?>">Edit</a>
                    <form method="post" action="manage_activities.php" onsubmit="return confirm('Remove this activity from the portfolio?');"><?= admin_csrf_field() ?><input type="hidden" name="id" value="<?= e((string) $activity['id']) ?>"><input type="hidden" name="action" value="delete"><button class="admin-delete" type="submit">Delete</button></form>
                </td></tr>
            <?php endforeach; ?>
            </tbody></table></div>
        <?php endif; ?>
    </section>
</div>
<?php admin_footer(); ?>
