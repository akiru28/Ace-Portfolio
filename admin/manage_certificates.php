<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/layout.php';
admin_require_login();

$pdo = database();
$errors = [];
$editing = [
    'id' => '',
    'title' => '',
    'issuer' => '',
    'certificate_file' => '',
    'sort_order' => '0',
];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    admin_verify_post();
    $action = admin_post_string('action');
    $idValue = admin_post_string('id');
    $id = $idValue === '' ? 0 : filter_var($idValue, FILTER_VALIDATE_INT);

    if ($id === false || $id < 0) {
        $errors[] = 'Invalid certificate record.';
    } elseif ($action === 'delete') {
        if ($id < 1) {
            $errors[] = 'Select a certificate to delete.';
        } else {
            $statement = $pdo->prepare('DELETE FROM certificates WHERE id = :id');
            $statement->execute(['id' => $id]);
            $deleted = $statement->rowCount() > 0;
            admin_flash_set($deleted ? 'success' : 'error', $deleted ? 'Certificate deleted.' : 'That certificate no longer exists.');
            admin_redirect('manage_certificates.php');
        }
    } elseif ($action === 'save') {
        $editing = [
            'id' => (string) $id,
            'title' => admin_post_string('title'),
            'issuer' => admin_post_string('issuer'),
            'certificate_file' => admin_post_string('certificate_file'),
            'sort_order' => admin_post_string('sort_order'),
        ];

        $upload = $_FILES['certificate_upload'] ?? null;
        if (is_array($upload) && ($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            if (($upload['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
                $errors[] = 'The certificate PDF could not be uploaded.';
            } elseif (($upload['size'] ?? 0) > 10 * 1024 * 1024) {
                $errors[] = 'Certificate PDF must be 10 MB or smaller.';
            } else {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file((string) $upload['tmp_name']);
                if ($mime !== 'application/pdf') {
                    $errors[] = 'Only PDF certificate files are allowed.';
                } else {
                    $uploadName = basename((string) $upload['name']);
                    $extension = strtolower(pathinfo($uploadName, PATHINFO_EXTENSION));
                    $baseName = pathinfo($uploadName, PATHINFO_FILENAME);
                    $safeName = preg_replace('/[^A-Za-z0-9._-]+/', '-', $baseName) ?: 'certificate';
                    if (upload_storage_uses_cloudinary()) {
                        try {
                            $editing['certificate_file'] = upload_asset_to_cloudinary(
                                (string) $upload['tmp_name'],
                                'portfolio/certificates',
                                'raw'
                            );
                        } catch (RuntimeException $exception) {
                            $errors[] = $exception->getMessage();
                        }
                    } else {
                        $fileName = $safeName . '-' . bin2hex(random_bytes(4)) . '.pdf';
                        $uploadDir = dirname(__DIR__) . '/assets/certificates';
                        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
                            $errors[] = 'The certificate upload folder could not be created.';
                        } elseif (!move_uploaded_file((string) $upload['tmp_name'], $uploadDir . DIRECTORY_SEPARATOR . $fileName)) {
                            $errors[] = 'The uploaded certificate could not be saved.';
                        } else {
                            $editing['certificate_file'] = 'assets/certificates/' . $fileName;
                        }
                    }
                }
            }
        }

        if ($editing['title'] === '') {
            $errors[] = 'Certificate title is required.';
        }
        if (!admin_certificate_file_is_valid($editing['certificate_file'])) {
            $errors[] = 'Certificate PDF must point to an existing file inside assets/certificates/.';
        }
        $sortOrder = filter_var($editing['sort_order'], FILTER_VALIDATE_INT);
        if ($sortOrder === false || $sortOrder < 0 || $sortOrder > 9999) {
            $errors[] = 'Display order must be a whole number from 0 to 9999.';
        }

        if ($errors === []) {
            $duplicate = $pdo->prepare(
                'SELECT COUNT(*) FROM certificates WHERE certificate_file = :file AND id <> :id'
            );
            $duplicate->execute(['file' => $editing['certificate_file'], 'id' => $id]);
            if ((int) $duplicate->fetchColumn() > 0) {
                $errors[] = 'That certificate PDF is already in the portfolio.';
            }
        }

        if ($errors === []) {
            $values = [
                'title' => $editing['title'],
                'issuer' => $editing['issuer'],
                'certificate_file' => $editing['certificate_file'],
                'sort_order' => $sortOrder,
            ];
            if ($id > 0) {
                $values['id'] = $id;
                $statement = $pdo->prepare(
                    'UPDATE certificates SET title = :title, issuer = :issuer,
                        certificate_file = :certificate_file, sort_order = :sort_order
                     WHERE id = :id'
                );
                $statement->execute($values);
                admin_flash_set('success', 'Certificate updated.');
            } else {
                $statement = $pdo->prepare(
                    'INSERT INTO certificates (title, issuer, certificate_file, sort_order)
                     VALUES (:title, :issuer, :certificate_file, :sort_order)'
                );
                $statement->execute($values);
                admin_flash_set('success', 'Certificate added.');
            }
            admin_redirect('manage_certificates.php');
        }
    } else {
        $errors[] = 'Choose a valid certificate action.';
    }
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' && isset($_GET['edit'])) {
    $editId = filter_var($_GET['edit'], FILTER_VALIDATE_INT);
    if ($editId === false || $editId < 1) {
        http_response_code(400);
        exit('Invalid certificate record.');
    }
    $statement = $pdo->prepare('SELECT id, title, issuer, certificate_file, sort_order FROM certificates WHERE id = :id');
    $statement->execute(['id' => $editId]);
    $record = $statement->fetch();
    if ($record === false) {
        http_response_code(404);
        exit('Certificate not found.');
    }
    $editing = $record;
}

$certificates = $pdo->query(
    'SELECT id, title, issuer, certificate_file, sort_order
     FROM certificates
     ORDER BY sort_order, id'
)->fetchAll();

admin_header('Manage certificates');
admin_flash_message();
?>
<section class="admin-page-heading">
    <p class="admin-eyebrow">PORTFOLIO CONTENT</p>
    <h1>Certificates</h1>
    <p class="admin-muted">Upload or link certificate PDFs and control the order shown on the public portfolio.</p>
</section>
<?php if ($errors !== []): ?><div class="notice-error admin-notice" role="alert"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
<div class="admin-management-grid">
    <section class="admin-panel">
        <p class="admin-eyebrow"><?= $editing['id'] !== '' ? 'EDIT CERTIFICATE' : 'ADD CERTIFICATE' ?></p>
        <h2><?= $editing['id'] !== '' ? 'Update certificate' : 'New certificate' ?></h2>
        <form class="admin-form" method="post" action="manage_certificates.php<?= $editing['id'] !== '' ? '?edit=' . rawurlencode((string) $editing['id']) : '' ?>" enctype="multipart/form-data">
            <?= admin_csrf_field() ?>
            <input type="hidden" name="id" value="<?= e((string) $editing['id']) ?>">
            <input type="hidden" name="action" value="save">
            <label>Certificate title<input name="title" required maxlength="180" value="<?= e((string) $editing['title']) ?>"></label>
            <label>Issuer<input name="issuer" maxlength="180" value="<?= e((string) $editing['issuer']) ?>"></label>
            <label>Upload PDF<input type="file" name="certificate_upload" accept="application/pdf,.pdf"><small>Maximum 10 MB. Uploading replaces the existing path.</small></label>
            <label>Certificate file path or URL<input name="certificate_file" value="<?= e((string) $editing['certificate_file']) ?>"><small>Required when no PDF is uploaded. Use an existing PDF under assets/certificates/ or a Cloudinary PDF URL.</small></label>
            <label>Display order<input type="number" name="sort_order" min="0" max="9999" step="1" value="<?= e((string) $editing['sort_order']) ?>"></label>
            <div class="form-actions"><button class="admin-button" type="submit"><?= $editing['id'] !== '' ? 'Save certificate' : 'Add certificate' ?></button><?php if ($editing['id'] !== ''): ?><a class="admin-button admin-button-quiet" href="manage_certificates.php">Cancel</a><?php endif; ?></div>
        </form>
    </section>
    <section class="admin-panel admin-list-panel">
        <div class="admin-list-heading"><div><p class="admin-eyebrow">CURRENT CERTIFICATES</p><h2><?= count($certificates) ?> certificates</h2></div></div>
        <?php if ($certificates === []): ?><p class="admin-empty">No certificates added yet.</p><?php else: ?>
            <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Certificate</th><th>Issuer</th><th>Actions</th></tr></thead><tbody>
            <?php foreach ($certificates as $certificate): ?>
                <tr><td><strong><?= e((string) $certificate['title']) ?></strong><small><?= e((string) $certificate['certificate_file']) ?></small></td><td><span class="admin-pill"><?= e((string) $certificate['issuer']) ?></span></td><td class="table-actions">
                    <a class="admin-text-link" href="<?= e(admin_asset_href((string) $certificate['certificate_file'])) ?>" target="_blank" rel="noopener noreferrer">View</a>
                    <a class="admin-text-link" href="manage_certificates.php?edit=<?= e((string) $certificate['id']) ?>">Edit</a>
                    <form method="post" action="manage_certificates.php" onsubmit="return confirm('Delete this certificate?');"><?= admin_csrf_field() ?><input type="hidden" name="id" value="<?= e((string) $certificate['id']) ?>"><input type="hidden" name="action" value="delete"><button class="admin-delete" type="submit">Delete</button></form>
                </td></tr>
            <?php endforeach; ?>
            </tbody></table></div>
        <?php endif; ?>
    </section>
</div>
<?php admin_footer(); ?>
