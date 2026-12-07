<?php
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/layout.php';
admin_require_login();

$pdo = database();
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    admin_verify_post();
    $id = filter_var(admin_post_string('id'), FILTER_VALIDATE_INT);
    $action = admin_post_string('action');
    if ($id === false || $id < 1) {
        http_response_code(400);
        exit('Invalid guestbook comment.');
    }
    if ($action === 'delete') {
        $statement = $pdo->prepare('DELETE FROM comments WHERE id = :id');
        $statement->execute(['id' => $id]);
        $changed = $statement->rowCount() > 0;
        admin_flash_set($changed ? 'success' : 'error', $changed ? 'Guestbook message deleted.' : 'That message no longer exists.');
    } elseif ($action === 'approve' || $action === 'hide') {
        $statement = $pdo->prepare('UPDATE comments SET is_approved = :approved WHERE id = :id');
        $statement->execute(['approved' => $action === 'approve' ? 1 : 0, 'id' => $id]);
        admin_flash_set('success', $action === 'approve' ? 'Guestbook message approved.' : 'Guestbook message hidden.');
    } else {
        http_response_code(400);
        exit('Invalid guestbook action.');
    }
    admin_redirect('manage_comments.php');
}

$pageValue = $_GET['page'] ?? '1';
$pageNumber = is_string($pageValue) ? filter_var($pageValue, FILTER_VALIDATE_INT) : false;
$page = max(1, $pageNumber === false ? 1 : $pageNumber);
$perPage = 25;
$total = (int) $pdo->query('SELECT COUNT(*) FROM comments')->fetchColumn();
$pendingCount = (int) $pdo->query('SELECT COUNT(*) FROM comments WHERE is_approved = 0')->fetchColumn();
$pageCount = max(1, (int) ceil($total / $perPage));
$page = min($page, $pageCount);
$statement = $pdo->prepare(
    'SELECT id, name, message, avatar, created_at, is_approved
     FROM comments ORDER BY is_approved ASC, created_at DESC, id DESC
     LIMIT :limit OFFSET :offset'
);
$statement->bindValue(':limit', $perPage, PDO::PARAM_INT);
$statement->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
$statement->execute();
$comments = $statement->fetchAll();

admin_header('Guestbook moderation');
admin_flash_message();
?>
<section class="admin-page-heading">
    <p class="admin-eyebrow">COMMUNITY MODERATION</p>
    <h1>Guestbook</h1>
    <p class="admin-muted"><?= $pendingCount ?> message<?= $pendingCount === 1 ? '' : 's' ?> awaiting approval. New guestbook posts are hidden until approved.</p>
</section>
<section class="admin-panel admin-list-panel">
    <div class="admin-list-heading"><div><p class="admin-eyebrow">ALL MESSAGES</p><h2><?= $total ?> total</h2></div></div>
    <?php if ($comments === []): ?><p class="admin-empty">No guestbook messages yet.</p><?php else: ?>
        <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Visitor</th><th>Message</th><th>Status</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($comments as $comment): ?>
            <?php $messagePreview = strlen((string) $comment['message']) > 100 ? substr((string) $comment['message'], 0, 100) . '...' : (string) $comment['message']; ?>
            <tr>
                <td><strong><?= e((string) $comment['name']) ?></strong><small><?= e((string) $comment['created_at']) ?></small></td>
                <td><details><summary><?= e($messagePreview) ?></summary><p class="admin-message-body"><?= nl2br(e((string) $comment['message'])) ?></p></details></td>
                <td><span class="admin-pill"><?= (int) $comment['is_approved'] === 1 ? 'Approved' : 'Pending' ?></span></td>
                <td class="table-actions">
                    <form method="post" action="manage_comments.php"><?= admin_csrf_field() ?><input type="hidden" name="id" value="<?= e((string) $comment['id']) ?>"><input type="hidden" name="action" value="<?= (int) $comment['is_approved'] === 1 ? 'hide' : 'approve' ?>"><button class="admin-text-link" type="submit"><?= (int) $comment['is_approved'] === 1 ? 'Hide' : 'Approve' ?></button></form>
                    <form method="post" action="manage_comments.php" onsubmit="return confirm('Delete this guestbook message?');"><?= admin_csrf_field() ?><input type="hidden" name="id" value="<?= e((string) $comment['id']) ?>"><input type="hidden" name="action" value="delete"><button class="admin-delete" type="submit">Delete</button></form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody></table></div>
        <?php if ($pageCount > 1): ?><nav class="admin-pagination" aria-label="Guestbook pages">
            <?php if ($page > 1): ?><a href="?page=<?= $page - 1 ?>" aria-label="Previous page">‹</a><?php endif; ?>
            <?php for ($number = max(1, $page - 2); $number <= min($pageCount, $page + 2); $number++): ?><a class="<?= $number === $page ? 'is-current' : '' ?>" href="?page=<?= $number ?>"><?= $number ?></a><?php endfor; ?>
            <?php if ($page < $pageCount): ?><a href="?page=<?= $page + 1 ?>" aria-label="Next page">›</a><?php endif; ?>
        </nav><?php endif; ?>
    <?php endif; ?>
</section>
<?php admin_footer(); ?>
