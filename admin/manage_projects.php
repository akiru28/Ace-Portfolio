<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/layout.php';
admin_require_login();

$pdo = database();
$errors = [];
$editing = [
    'id' => '',
    'project_title' => '',
    'project_description' => '',
    'project_category' => '',
    'technologies' => '',
    'project_image' => '',
    'github_url' => '',
    'demo_url' => '',
    'sort_order' => '0',
];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    admin_verify_post();
    $action = admin_post_string('action');
    $idValue = admin_post_string('id');
    $id = $idValue === '' ? 0 : filter_var($idValue, FILTER_VALIDATE_INT);

    if ($id === false || $id < 0) {
        $errors[] = 'Invalid project record.';
    } elseif ($action === 'delete') {
        if ($id < 1) {
            $errors[] = 'Select a project to delete.';
        } else {
            $statement = $pdo->prepare('DELETE FROM projects WHERE id = :id');
            $statement->execute(['id' => $id]);
            $deleted = $statement->rowCount() > 0;
            admin_flash_set($deleted ? 'success' : 'error', $deleted ? 'Project deleted.' : 'That project no longer exists.');
            admin_redirect('manage_projects.php');
        }
    } elseif ($action === 'save') {
        $editing = [
            'id' => (string) $id,
            'project_title' => admin_post_string('project_title'),
            'project_description' => admin_post_string('project_description'),
            'project_category' => admin_post_string('project_category'),
            'technologies' => admin_post_string('technologies'),
            'project_image' => admin_post_string('project_image'),
            'github_url' => admin_post_string('github_url'),
            'demo_url' => admin_post_string('demo_url'),
            'sort_order' => admin_post_string('sort_order'),
        ];
        $imageUpload = $_FILES['project_image_upload'] ?? null;
        $hasImageUpload = is_array($imageUpload)
            && ($imageUpload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
        $imageUploadExtension = '';
        if ($hasImageUpload) {
            if (($imageUpload['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
                $errors[] = 'The project image could not be uploaded.';
            } elseif (($imageUpload['size'] ?? 0) > 5 * 1024 * 1024) {
                $errors[] = 'Project image must be 5 MB or smaller.';
            } else {
                $imageTypes = [
                    'image/jpeg' => 'jpg',
                    'image/png' => 'png',
                    'image/webp' => 'webp',
                    'image/gif' => 'gif',
                ];
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file((string) $imageUpload['tmp_name']);
                $imageInfo = @getimagesize((string) $imageUpload['tmp_name']);
                if (!isset($imageTypes[$mime]) || $imageInfo === false || $imageInfo['mime'] !== $mime) {
                    $errors[] = 'Use a valid JPG, PNG, WebP, or GIF image.';
                } else {
                    $imageUploadExtension = $imageTypes[$mime];
                }
            }
        }
        if ($editing['project_title'] === '' || $editing['project_description'] === '') {
            $errors[] = 'Project title and description are required.';
        }
        if (!$hasImageUpload && !admin_local_asset_is_valid($editing['project_image'])) {
            $errors[] = $id > 0
                ? 'The current project image is missing. Upload a replacement image.'
                : 'Upload an image for this project.';
        }
        if (!admin_http_url_is_valid($editing['github_url']) || !admin_http_url_is_valid($editing['demo_url'])) {
            $errors[] = 'Project links must be valid HTTP or HTTPS URLs, or left blank.';
        }
        $sortOrder = filter_var($editing['sort_order'], FILTER_VALIDATE_INT);
        if ($sortOrder === false || $sortOrder < 0 || $sortOrder > 9999) {
            $errors[] = 'Display order must be a whole number from 0 to 9999.';
        }

        if ($errors === []) {
            $duplicate = $pdo->prepare('SELECT COUNT(*) FROM projects WHERE project_title = :title AND id <> :id');
            $duplicate->execute(['title' => $editing['project_title'], 'id' => $id]);
            if ((int) $duplicate->fetchColumn() > 0) {
                $errors[] = 'A project with that title already exists.';
            }
        }

        if ($errors === []) {
            if ($hasImageUpload) {
                if (upload_storage_uses_cloudinary()) {
                    try {
                        $editing['project_image'] = upload_asset_to_cloudinary(
                            (string) $imageUpload['tmp_name'],
                            'portfolio/projects',
                            'image'
                        );
                    } catch (RuntimeException $exception) {
                        $errors[] = $exception->getMessage();
                    }
                } else {
                    $uploadDir = dirname(__DIR__) . '/assets/images';
                    $fileName = 'project-' . bin2hex(random_bytes(8)) . '.' . $imageUploadExtension;
                    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
                        $errors[] = 'The project image folder could not be created.';
                    } elseif (!move_uploaded_file((string) $imageUpload['tmp_name'], $uploadDir . DIRECTORY_SEPARATOR . $fileName)) {
                        $errors[] = 'The uploaded project image could not be saved.';
                    } else {
                        $editing['project_image'] = 'assets/images/' . $fileName;
                    }
                }
            }
        }

        if ($errors === []) {
            $values = [
                'project_title' => $editing['project_title'],
                'project_description' => $editing['project_description'],
                'project_category' => $editing['project_category'],
                'technologies' => implode(', ', array_values(array_filter(array_map('trim', explode(',', $editing['technologies']))))),
                'project_image' => $editing['project_image'],
                'github_url' => $editing['github_url'],
                'demo_url' => $editing['demo_url'],
                'sort_order' => $sortOrder,
            ];
            if ($id > 0) {
                $values['id'] = $id;
                $statement = $pdo->prepare(
                    'UPDATE projects SET project_title = :project_title, project_description = :project_description,
                        project_category = :project_category, technologies = :technologies, project_image = :project_image,
                        github_url = :github_url, demo_url = :demo_url, sort_order = :sort_order
                     WHERE id = :id'
                );
                $statement->execute($values);
                admin_flash_set('success', 'Project updated.');
            } else {
                $statement = $pdo->prepare(
                    'INSERT INTO projects (project_title, project_description, project_category, technologies, project_image, github_url, demo_url, sort_order)
                     VALUES (:project_title, :project_description, :project_category, :technologies, :project_image, :github_url, :demo_url, :sort_order)'
                );
                $statement->execute($values);
                admin_flash_set('success', 'Project added.');
            }
            admin_redirect('manage_projects.php');
        }
    } else {
        $errors[] = 'Choose a valid project action.';
    }
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' && isset($_GET['edit'])) {
    $editId = filter_var($_GET['edit'], FILTER_VALIDATE_INT);
    if ($editId === false || $editId < 1) {
        http_response_code(400);
        exit('Invalid project record.');
    }
    $statement = $pdo->prepare('SELECT id, project_title, project_description, project_category, technologies, project_image, github_url, demo_url, sort_order FROM projects WHERE id = :id');
    $statement->execute(['id' => $editId]);
    $record = $statement->fetch();
    if ($record === false) {
        http_response_code(404);
        exit('Project not found.');
    }
    $editing = $record;
}

$projects = $pdo->query('SELECT id, project_title, project_description, project_category, technologies, project_image, sort_order FROM projects ORDER BY sort_order, id')->fetchAll();
admin_header('Manage projects');
admin_flash_message();
?>
<section class="admin-page-heading">
    <p class="admin-eyebrow">PORTFOLIO CONTENT</p>
    <h1>Projects</h1>
    <p class="admin-muted">Add, edit, and remove the work shown on the portfolio and resume.</p>
</section>
<?php if ($errors !== []): ?><div class="notice-error admin-notice" role="alert"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
<div class="admin-management-grid">
    <section class="admin-panel">
        <p class="admin-eyebrow"><?= $editing['id'] !== '' ? 'EDIT PROJECT' : 'ADD PROJECT' ?></p>
        <h2><?= $editing['id'] !== '' ? 'Update project' : 'New project' ?></h2>
        <form class="admin-form" method="post" action="manage_projects.php<?= $editing['id'] !== '' ? '?edit=' . rawurlencode((string) $editing['id']) : '' ?>" enctype="multipart/form-data">
            <?= admin_csrf_field() ?>
            <input type="hidden" name="id" value="<?= e((string) $editing['id']) ?>">
            <input type="hidden" name="action" value="save">
            <label>Project title<input name="project_title" required maxlength="180" value="<?= e((string) $editing['project_title']) ?>"></label>
            <label>Description<textarea name="project_description" rows="4" required><?= e((string) $editing['project_description']) ?></textarea></label>
            <label>Category<input name="project_category" maxlength="150" value="<?= e((string) $editing['project_category']) ?>"></label>
            <label>Technologies<input name="technologies" maxlength="500" placeholder="React, PHP, MySQL" value="<?= e((string) $editing['technologies']) ?>"><small>Separate tags with commas.</small></label>
            <input type="hidden" name="project_image" value="<?= e((string) $editing['project_image']) ?>">
            <?php if ($editing['project_image'] !== '' && admin_local_asset_is_valid((string) $editing['project_image'])): ?>
                <div class="project-image-preview"><span>Current image</span><img src="<?= e(admin_asset_href((string) $editing['project_image'])) ?>" alt="Current project image preview"></div>
            <?php endif; ?>
            <label>Project image<input type="file" name="project_image_upload" accept="image/jpeg,image/png,image/webp,image/gif"><small>JPG, PNG, WebP, or GIF. Maximum 5 MB. <?= $editing['id'] !== '' ? 'Leave blank to keep the current image.' : 'Required for new projects.' ?></small></label>
            <label>GitHub URL<input type="url" name="github_url" value="<?= e((string) $editing['github_url']) ?>"></label>
            <label>Live demo URL<input type="url" name="demo_url" value="<?= e((string) $editing['demo_url']) ?>"></label>
            <label>Display order<input type="number" name="sort_order" min="0" max="9999" step="1" value="<?= e((string) $editing['sort_order']) ?>"></label>
            <div class="form-actions"><button class="admin-button" type="submit"><?= $editing['id'] !== '' ? 'Save project' : 'Add project' ?></button><?php if ($editing['id'] !== ''): ?><a class="admin-button admin-button-quiet" href="manage_projects.php">Cancel</a><?php endif; ?></div>
        </form>
    </section>
    <section class="admin-panel admin-list-panel">
        <div class="admin-list-heading"><div><p class="admin-eyebrow">CURRENT PROJECTS</p><h2><?= count($projects) ?> projects</h2></div></div>
        <?php if ($projects === []): ?><p class="admin-empty">No projects added yet.</p><?php else: ?>
            <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Project</th><th>Category</th><th>Actions</th></tr></thead><tbody>
            <?php foreach ($projects as $project): ?>
                <tr><td><strong><?= e((string) $project['project_title']) ?></strong><small><?= e((string) $project['project_description']) ?></small></td><td><span class="admin-pill"><?= e((string) $project['project_category']) ?></span></td><td class="table-actions">
                    <a class="admin-text-link" href="manage_projects.php?edit=<?= e((string) $project['id']) ?>">Edit</a>
                    <form method="post" action="manage_projects.php" onsubmit="return confirm('Delete this project?');"><?= admin_csrf_field() ?><input type="hidden" name="id" value="<?= e((string) $project['id']) ?>"><input type="hidden" name="action" value="delete"><button class="admin-delete" type="submit">Delete</button></form>
                </td></tr>
            <?php endforeach; ?>
            </tbody></table></div>
        <?php endif; ?>
    </section>
</div>
<?php admin_footer(); ?>
