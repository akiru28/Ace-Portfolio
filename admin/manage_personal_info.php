<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/layout.php';
admin_require_login();

$pdo = database();
$record = $pdo->query('SELECT * FROM personal_info WHERE id = 1')->fetch();
if ($record === false) {
    throw new RuntimeException('Portfolio profile record is missing. Import database/schema.sql first.');
}

$fields = [
    'full_name', 'short_name', 'professional_title', 'tagline', 'about_me', 'about_journey',
    'about_goal', 'email', 'phone', 'address', 'profile_image', 'about_image', 'photo_label',
    'course', 'resume_path', 'social_facebook', 'social_github', 'social_linkedin',
    'social_instagram', 'stat_years', 'stat_projects', 'stat_technologies',
];
$data = $record;
$errors = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    admin_verify_post();
    foreach ($fields as $field) {
        $data[$field] = admin_post_string($field);
    }

    foreach (['full_name', 'professional_title', 'tagline', 'about_me', 'about_journey', 'address'] as $required) {
        if ($data[$required] === '') {
            $errors[] = 'Please fill in ' . str_replace('_', ' ', $required) . '.';
        }
    }

    if ($data['email'] !== '' && filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Enter a valid contact email address.';
    }
    foreach (['social_facebook', 'social_github', 'social_linkedin', 'social_instagram'] as $field) {
        if (!admin_http_url_is_valid($data[$field])) {
            $errors[] = 'Social profile links must be valid HTTP or HTTPS URLs.';
            break;
        }
    }
    foreach (['profile_image', 'about_image'] as $field) {
        $uploadKey = $field . '_upload';
        $upload = $_FILES[$uploadKey] ?? null;
        $hasUpload = is_array($upload) && ($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
        if (!$hasUpload && !admin_local_asset_is_valid($data[$field], false)) {
            $errors[] = 'Profile photo paths must point to an existing file inside assets/images/.';
            break;
        }
    }
    if (!admin_document_asset_is_valid($data['resume_path'], false)) {
        $errors[] = 'Resume path must be blank or point to an existing file inside assets/images/, assets/certificates/, or assets/documents/.';
    }

    if ($errors === []) {
        $imageTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
        ];
        foreach (['profile_image', 'about_image'] as $field) {
            $upload = $_FILES[$field . '_upload'] ?? null;
            if (!is_array($upload) || ($upload['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if (($upload['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
                $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' upload failed.';
                continue;
            }
            if (($upload['size'] ?? 0) > 5 * 1024 * 1024) {
                $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' must be 5 MB or smaller.';
                continue;
            }
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file((string) $upload['tmp_name']);
            $imageInfo = @getimagesize((string) $upload['tmp_name']);
            if (!isset($imageTypes[$mime]) || $imageInfo === false || $imageInfo['mime'] !== $mime) {
                $errors[] = 'Use a valid JPG, PNG, WebP, or GIF image for ' . str_replace('_', ' ', $field) . '.';
            }
        }
    }

    if ($errors === []) {
        foreach (['profile_image', 'about_image'] as $field) {
            $upload = $_FILES[$field . '_upload'] ?? null;
            if (!is_array($upload) || ($upload['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if (upload_storage_uses_cloudinary()) {
                try {
                    $data[$field] = upload_asset_to_cloudinary(
                        (string) $upload['tmp_name'],
                        'portfolio/profile',
                        'image'
                    );
                } catch (RuntimeException $exception) {
                    $errors[] = $exception->getMessage();
                }
            } else {
                $uploadDir = dirname(__DIR__) . '/assets/images/profile';
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file((string) $upload['tmp_name']);
                $fileName = 'profile-' . bin2hex(random_bytes(8)) . '.' . $imageTypes[$mime];
                if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
                    $errors[] = 'The profile image folder could not be created.';
                } elseif (!move_uploaded_file((string) $upload['tmp_name'], $uploadDir . DIRECTORY_SEPARATOR . $fileName)) {
                    $errors[] = 'The uploaded profile image could not be saved.';
                } else {
                    $data[$field] = 'assets/images/profile/' . $fileName;
                }
            }
        }
    }

    if ($errors === []) {
        $statement = $pdo->prepare(
            'UPDATE personal_info SET
                full_name = :full_name, short_name = :short_name, professional_title = :professional_title,
                tagline = :tagline, about_me = :about_me, about_journey = :about_journey, about_goal = :about_goal,
                email = :email, phone = :phone, address = :address, profile_image = :profile_image,
                about_image = :about_image, photo_label = :photo_label, course = :course, resume_path = :resume_path,
                social_facebook = :social_facebook, social_github = :social_github,
                social_linkedin = :social_linkedin, social_instagram = :social_instagram,
                stat_years = :stat_years, stat_projects = :stat_projects, stat_technologies = :stat_technologies
             WHERE id = 1'
        );
        $params = [];
        foreach ($fields as $field) {
            $params[$field] = $data[$field];
        }
        $statement->execute($params);
        admin_flash_set('success', 'Personal information updated.');
        admin_redirect('manage_personal_info.php');
    }
}

admin_header('Personal information');
admin_flash_message();
?>
<section class="admin-page-heading">
    <p class="admin-eyebrow">PROFILE SETTINGS</p>
    <h1>Personal information</h1>
    <p class="admin-muted">Update your bio, contact details, photos, and social links.</p>
</section>
<?php if ($errors !== []): ?><div class="notice-error admin-notice" role="alert"><?php foreach ($errors as $error): ?><p><?= e($error) ?></p><?php endforeach; ?></div><?php endif; ?>
<form class="admin-panel admin-form admin-content-form" method="post" enctype="multipart/form-data" action="manage_personal_info.php">
    <?= admin_csrf_field() ?>
    <h2 class="form-section-title">Identity &amp; contact</h2>
    <div class="form-grid">
        <label>Full name<input name="full_name" required maxlength="150" value="<?= e((string) $data['full_name']) ?>"></label>
        <label>Short name<input name="short_name" maxlength="80" value="<?= e((string) $data['short_name']) ?>"></label>
        <label>Professional title<input name="professional_title" required maxlength="150" value="<?= e((string) $data['professional_title']) ?>"></label>
        <label>Course / degree<input name="course" maxlength="150" value="<?= e((string) $data['course']) ?>"></label>
        <label>Email<input type="email" name="email" maxlength="150" value="<?= e((string) $data['email']) ?>"></label>
        <label>Phone<input name="phone" maxlength="50" value="<?= e((string) $data['phone']) ?>"></label>
        <label class="form-span">Location<input name="address" required maxlength="255" value="<?= e((string) $data['address']) ?>"></label>
        <label class="form-span">Tagline<textarea name="tagline" rows="2" required maxlength="500"><?= e((string) $data['tagline']) ?></textarea></label>
    </div>
    <h2 class="form-section-title">About section</h2>
    <div class="form-grid">
        <label class="form-span">Introduction<textarea name="about_me" rows="3" required><?= e((string) $data['about_me']) ?></textarea></label>
        <label class="form-span">Journey<textarea name="about_journey" rows="3" required><?= e((string) $data['about_journey']) ?></textarea></label>
        <label class="form-span">Goal<textarea name="about_goal" rows="2"><?= e((string) $data['about_goal']) ?></textarea></label>
        <label>Photo label<input name="photo_label" maxlength="80" value="<?= e((string) $data['photo_label']) ?>"></label>
    </div>
    <h2 class="form-section-title">Images &amp; resume</h2>
    <div class="form-grid">
        <label>Hero photo<input type="file" name="profile_image_upload" accept="image/jpeg,image/png,image/webp,image/gif"><input type="hidden" name="profile_image" value="<?= e((string) $data['profile_image']) ?>"><small>Current: <?= e((string) $data['profile_image']) ?> · JPG, PNG, WebP, or GIF up to 5 MB.</small></label>
        <label>About photo<input type="file" name="about_image_upload" accept="image/jpeg,image/png,image/webp,image/gif"><input type="hidden" name="about_image" value="<?= e((string) $data['about_image']) ?>"><small>Current: <?= e((string) $data['about_image']) ?> · JPG, PNG, WebP, or GIF up to 5 MB.</small></label>
        <label class="form-span">Resume document path<input name="resume_path" value="<?= e((string) $data['resume_path']) ?>"><small>Leave blank to hide the resume link, or use an existing file under assets/images/, assets/certificates/, or assets/documents/.</small></label>
    </div>
    <h2 class="form-section-title">Social links &amp; profile stats</h2>
    <div class="form-grid">
        <label>Facebook URL<input type="url" name="social_facebook" value="<?= e((string) $data['social_facebook']) ?>"></label>
        <label>GitHub URL<input type="url" name="social_github" value="<?= e((string) $data['social_github']) ?>"></label>
        <label>LinkedIn URL<input type="url" name="social_linkedin" value="<?= e((string) $data['social_linkedin']) ?>"></label>
        <label>Instagram URL<input type="url" name="social_instagram" value="<?= e((string) $data['social_instagram']) ?>"></label>
        <label>Years learning<input name="stat_years" maxlength="30" value="<?= e((string) $data['stat_years']) ?>"></label>
        <label>Projects completed<input name="stat_projects" maxlength="30" value="<?= e((string) $data['stat_projects']) ?>"></label>
        <label>Technologies<input name="stat_technologies" maxlength="30" value="<?= e((string) $data['stat_technologies']) ?>"></label>
    </div>
    <div class="form-actions"><button class="admin-button" type="submit">Save profile changes</button><a class="admin-button admin-button-quiet" href="../index.php" target="_blank" rel="noopener noreferrer">Preview site</a></div>
</form>
<?php admin_footer(); ?>
