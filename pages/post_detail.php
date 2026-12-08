<?php
$pageTitle = 'Postingan';
require_once '../includes/header.php';
requireLogin();

$post_id = (int) ($_GET['id'] ?? 0);
$uid     = (int) $_SESSION['user_id'];

if (!$post_id) {
    header('Location: ' . appUrl('index.php'));
    exit;
}

// Fetch post
$stmt = $conn->prepare("
    SELECT p.*, u.username, u.avatar,
           (SELECT COUNT(*) FROM likes WHERE post_id = p.id) AS like_count,
           (SELECT COUNT(*) FROM likes WHERE post_id = p.id AND user_id = ?) AS user_liked
    FROM posts p
    JOIN users u ON u.id = p.user_id
    WHERE p.id = ?
");
$stmt->bind_param('ii', $uid, $post_id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
    echo '<div class="container"><p class="text-muted mt-3">Postingan tidak ditemukan.</p></div>';
    require_once '../includes/footer.php';
    exit;
}

// Handle comment POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment = trim($_POST['comment'] ?? '');
    if ($comment) {
        $ins = $conn->prepare('INSERT INTO comments (user_id, post_id, comment) VALUES (?, ?, ?)');
        $ins->bind_param('iis', $uid, $post_id, $comment);
        $ins->execute();
        header('Location: ' . appUrl('pages/post_detail.php?id=' . $post_id));
        exit;
    }
}

// Fetch all comments
$comments = $conn->query("
    SELECT c.*, u.username, u.avatar
    FROM comments c
    JOIN users u ON u.id = c.user_id
    WHERE c.post_id = $post_id
    ORDER BY c.created_at ASC
")->fetch_all(MYSQLI_ASSOC);
?>

<div class="container" style="max-width:900px;">
    <div class="modal" style="position:static;max-width:100%;height:auto;border:1px solid var(--border);border-radius:var(--radius);">
        <!-- Image -->
        <div class="modal-image" style="flex:1;min-height:400px;">
            <img src="uploads/posts/<?= htmlspecialchars($post['image']) ?>"
                 alt="post"
                 style="width:100%;height:100%;object-fit:contain;background:#000;">
        </div>

        <!-- Side panel -->
        <div class="modal-side">
            <!-- Post owner -->
            <div class="post-header" style="border-bottom:1px solid var(--border);">
                <a href="pages/profile.php?user=<?= urlencode($post['username']) ?>">
                    <img src="uploads/avatars/<?= htmlspecialchars($post['avatar']) ?>" alt="avatar">
                </a>
                <a href="pages/profile.php?user=<?= urlencode($post['username']) ?>" class="username">
                    <?= htmlspecialchars($post['username']) ?>
                </a>
            </div>

            <!-- Caption -->
            <?php if ($post['caption']): ?>
            <div class="post-caption" style="padding:14px 16px;border-bottom:1px solid var(--border);">
                <span class="username"><?= htmlspecialchars($post['username']) ?></span>
                <?= htmlspecialchars($post['caption']) ?>
            </div>
            <?php endif; ?>

            <!-- Comments list -->
            <div style="flex:1;overflow-y:auto;padding:12px 16px;">
                <?php foreach ($comments as $c): ?>
                <div class="comment-item" style="margin-bottom:12px;">
                    <img src="uploads/avatars/<?= htmlspecialchars($c['avatar']) ?>"
                         alt="avatar"
                         style="width:28px;height:28px;border-radius:50%;object-fit:cover;display:inline-block;vertical-align:middle;margin-right:8px;">
                    <span class="username"><?= htmlspecialchars($c['username']) ?></span>
                    <?= htmlspecialchars($c['comment']) ?>
                    <span class="comment-time"><?= date('d M Y', strtotime($c['created_at'])) ?></span>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Actions -->
            <div style="border-top:1px solid var(--border);">
                <div class="post-actions">
                    <button class="btn-like<?= $post['user_liked'] ? ' liked' : '' ?>"
                            data-post-id="<?= $post['id'] ?>">
                        <i class="fa fa-heart" style="<?= $post['user_liked'] ? 'color:#ed4956' : '' ?>"></i>
                    </button>
                </div>
                <div class="post-likes" style="padding-bottom:8px;">
                    <span class="like-count" data-post-id="<?= $post['id'] ?>">
                        <?= $post['like_count'] ?> suka
                    </span>
                </div>

                <!-- Comment form -->
                <form method="POST" class="comment-form">
                    <input type="text" name="comment" class="comment-input"
                           placeholder="Tambahkan komentar..." autocomplete="off" required>
                    <button type="submit">Kirim</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
