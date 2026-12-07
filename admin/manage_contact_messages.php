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
        exit('Invalid contact message.');
    }
    if ($action === 'delete') {
        $statement = $pdo->prepare('DELETE FROM contact_messages WHERE id = :id');
        $statement->execute(['id' => $id]);
        $deleted = $statement->rowCount() > 0;
        admin_flash_set($deleted ? 'success' : 'error', $deleted ? 'Message deleted.' : 'That message no longer exists.');
    } elseif ($action === 'read' || $action === 'unread') {
        $statement = $pdo->prepare('UPDATE contact_messages SET is_read = :is_read WHERE id = :id');
        $statement->execute(['is_read' => $action === 'read' ? 1 : 0, 'id' => $id]);
        admin_flash_set('success', $action === 'read' ? 'Message marked as read.' : 'Message marked as unread.');
    } else {
        http_response_code(400);
        exit('Invalid inbox action.');
    }
    $redirectQuery = isset($_GET['q']) ? '?q=' . rawurlencode((string) $_GET['q']) : '';
    admin_redirect('manage_contact_messages.php' . $redirectQuery);
}

$searchValue = $_GET['q'] ?? '';
$search = is_string($searchValue) ? trim($searchValue) : '';
$pageValue = $_GET['page'] ?? '1';
$pageNumber = is_string($pageValue) ? filter_var($pageValue, FILTER_VALIDATE_INT) : false;
$page = max(1, $pageNumber === false ? 1 : $pageNumber);
$perPage = 25;
$where = '';
$params = [];
if ($search !== '') {
    $where = 'WHERE name LIKE :name OR email LIKE :email OR message LIKE :message';
    $params = ['name' => '%' . $search . '%', 'email' => '%' . $search . '%', 'message' => '%' . $search . '%'];
}
$countStatement = $pdo->prepare("SELECT COUNT(*) FROM contact_messages $where");
$countStatement->execute($params);
$total = (int) $countStatement->fetchColumn();
$pageCount = max(1, (int) ceil($total / $perPage));
$page = min($page, $pageCount);
$statement = $pdo->prepare(
    "SELECT id, name, email, message, created_at, is_read
     FROM contact_messages $where
     ORDER BY created_at DESC, id DESC
     LIMIT :limit OFFSET :offset"
);
foreach ($params as $key => $value) {
    $statement->bindValue(':' . $key, $value, PDO::PARAM_STR);
}
$statement->bindValue(':limit', $perPage, PDO::PARAM_INT);
$statement->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
$statement->execute();
$messages = $statement->fetchAll();
$unreadCount = (int) $pdo->query('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0')->fetchColumn();

admin_header('Contact inbox');
admin_flash_message();
?>
<section class="admin-page-heading">
    <p class="admin-eyebrow">VISITOR MESSAGES</p>
    <h1>Contact inbox</h1>
    <p class="admin-muted"><?= $unreadCount ?> unread message<?= $unreadCount === 1 ? '' : 's' ?>. Replies open in your email app.</p>
</section>
<section class="admin-panel admin-list-panel">
    <div class="admin-list-heading">
        <div><p class="admin-eyebrow">INBOX</p><h2><?= $total ?> message<?= $total === 1 ? '' : 's' ?></h2></div>
        <form class="admin-search-form" method="get" action="manage_contact_messages.php"><label class="sr-only" for="message-search">Search messages</label><input id="message-search" name="q" value="<?= e($search) ?>" placeholder="Search name, email, message"><button class="admin-button admin-button-quiet" type="submit">Search</button></form>
    </div>
    <?php if ($messages === []): ?><p class="admin-empty"><?= $search !== '' ? 'No messages match your search.' : 'Your inbox is empty.' ?></p><?php else: ?>
        <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Sender</th><th>Message</th><th>Received</th><th>Actions</th></tr></thead><tbody>
        <?php foreach ($messages as $message): ?>
            <?php $messagePreview = strlen((string) $message['message']) > 100 ? substr((string) $message['message'], 0, 100) . '...' : (string) $message['message']; ?>
            <tr>
                <td><strong><?= e((string) $message['name']) ?></strong><small><a href="mailto:<?= e((string) $message['email']) ?>"><?= e((string) $message['email']) ?></a></small></td>
                <td><details><summary><?= e($messagePreview) ?></summary><p class="admin-message-body"><?= nl2br(e((string) $message['message'])) ?></p></details></td>
                <td><span class="admin-pill"><?= e((string) $message['created_at']) ?></span><small><?= (int) $message['is_read'] === 1 ? 'Read' : 'Unread' ?></small></td>
                <td class="table-actions">
                    <a class="admin-text-link" href="mailto:<?= e((string) $message['email']) ?>?subject=<?= rawurlencode('Re: Portfolio contact message') ?>">Reply</a>
                    <form method="post" action="manage_contact_messages.php<?= $search !== '' ? '?q=' . rawurlencode($search) : '' ?>"><?= admin_csrf_field() ?><input type="hidden" name="id" value="<?= e((string) $message['id']) ?>"><input type="hidden" name="action" value="<?= (int) $message['is_read'] === 1 ? 'unread' : 'read' ?>"><button class="admin-text-link" type="submit"><?= (int) $message['is_read'] === 1 ? 'Unread' : 'Mark read' ?></button></form>
                    <form method="post" action="manage_contact_messages.php<?= $search !== '' ? '?q=' . rawurlencode($search) : '' ?>" onsubmit="return confirm('Delete this message?');"><?= admin_csrf_field() ?><input type="hidden" name="id" value="<?= e((string) $message['id']) ?>"><input type="hidden" name="action" value="delete"><button class="admin-delete" type="submit">Delete</button></form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody></table></div>
        <?php if ($pageCount > 1): ?><nav class="admin-pagination" aria-label="Inbox pages">
            <?php if ($page > 1): ?><a href="?<?= http_build_query(array_filter(['q' => $search, 'page' => $page - 1], static fn ($value) => $value !== '')) ?>" aria-label="Previous page">‹</a><?php endif; ?>
            <?php for ($number = max(1, $page - 2); $number <= min($pageCount, $page + 2); $number++): ?><a class="<?= $number === $page ? 'is-current' : '' ?>" href="?<?= http_build_query(array_filter(['q' => $search, 'page' => $number], static fn ($value) => $value !== '')) ?>"><?= $number ?></a><?php endfor; ?>
            <?php if ($page < $pageCount): ?><a href="?<?= http_build_query(array_filter(['q' => $search, 'page' => $page + 1], static fn ($value) => $value !== '')) ?>" aria-label="Next page">›</a><?php endif; ?>
        </nav><?php endif; ?>
    <?php endif; ?>
</section>
<?php admin_footer(); ?>
