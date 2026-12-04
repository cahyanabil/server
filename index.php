<?php
$pageTitle = 'Beranda';
require_once 'includes/header.php';
requireLogin();

// Fetch posts: from users the current user follows + own posts
$uid = (int) $_SESSION['user_id'];

$sql = "
    SELECT
        p.id          AS post_id,
        p.image,
        p.caption,
        p.created_at,
        u.id          AS user_id,
        u.username,
        u.avatar,
        (SELECT COUNT(*) FROM likes    WHERE post_id = p.id) AS like_count,
        (SELECT COUNT(*) FROM comments WHERE post_id = p.id) AS comment_count,
        (SELECT COUNT(*) FROM likes    WHERE post_id = p.id AND user_id = $uid) AS user_liked
    FROM posts p
    JOIN users u ON u.id = p.user_id
    WHERE p.user_id = $uid
       OR p.user_id IN (
           SELECT following_id FROM follows WHERE follower_id = $uid
       )
    ORDER BY p.created_at DESC
    LIMIT 30
";

$posts = $conn->query($sql)->fetch_all(MYSQLI_ASSOC);

// Suggestions (users not followed)
$sugg_sql = "
    SELECT u.id, u.username, u.avatar, u.full_name
    FROM users u
    WHERE u.id != $uid
      AND u.id NOT IN (SELECT following_id FROM follows WHERE follower_id = $uid)
    ORDER BY RAND()
    LIMIT 5
";
$suggestions = $conn->query($sugg_sql)->fetch_all(MYSQLI_ASSOC);
?>

<div class="feed-layout">
    <!-- Feed -->
    <div class="feed">
        <?php if (empty($posts)): ?>
            <div class="empty-state">
                <i class="fa fa-camera"></i>
                <h3>Belum ada postingan</h3>
                <p>Ikuti pengguna lain atau buat postingan pertamamu.</p>
                <a href="/pages/create_post.php" class="btn-primary" style="display:inline-block;margin-top:14px;padding:10px 24px;border-radius:8px;">
                    Buat Postingan
                </a>
            </div>
        <?php else: ?>
            <?php foreach ($posts as $post): ?>
            <?php
                // Fetch 2 preview comments
                $pid = (int) $post['post_id'];
                $comments_sql = "
                    SELECT c.comment, c.created_at, u.username
                    FROM comments c
                    JOIN users u ON u.id = c.user_id
                    WHERE c.post_id = $pid
                    ORDER BY c.created_at ASC
                    LIMIT 2
                ";
                $preview_comments = $conn->query($comments_sql)->fetch_all(MYSQLI_ASSOC);
            ?>
            <article class="card" id="post-<?= $post['post_id'] ?>">
                <!-- Header -->
                <div class="post-header">
                    <a href="/pages/profile.php?user=<?= urlencode($post['username']) ?>">
                        <img src="/uploads/avatars/<?= htmlspecialchars($post['avatar']) ?>"
                             alt="<?= htmlspecialchars($post['username']) ?>">
                    </a>
                    <a href="/pages/profile.php?user=<?= urlencode($post['username']) ?>" class="username">
                        <?= htmlspecialchars($post['username']) ?>
                    </a>
                    <span class="post-time"><?= date('d M Y', strtotime($post['created_at'])) ?></span>
                </div>

                <!-- Image -->
                <div class="post-image">
                    <img src="/uploads/posts/<?= htmlspecialchars($post['image']) ?>"
                         alt="post" loading="lazy">
                </div>

                <!-- Actions -->
                <div class="post-actions">
                    <button class="btn-like<?= $post['user_liked'] ? ' liked' : '' ?>"
                            data-post-id="<?= $post['post_id'] ?>">
                        <i class="fa fa-heart" style="<?= $post['user_liked'] ? 'color:#ed4956' : '' ?>"></i>
                    </button>
                    <button onclick="document.getElementById('comment-input-<?= $post['post_id'] ?>').focus()">
                        <i class="fa fa-comment"></i>
                    </button>
                </div>

                <!-- Likes -->
                <div class="post-likes">
                    <span class="like-count" data-post-id="<?= $post['post_id'] ?>">
                        <?= $post['like_count'] ?> suka
                    </span>
                </div>

                <!-- Caption -->
                <?php if ($post['caption']): ?>
                <div class="post-caption">
                    <span class="username"><?= htmlspecialchars($post['username']) ?></span>
                    <?= htmlspecialchars($post['caption']) ?>
                </div>
                <?php endif; ?>

                <!-- Comments preview -->
                <?php if ($post['comment_count'] > 2): ?>
                <a href="/pages/post_detail.php?id=<?= $post['post_id'] ?>" class="view-all-comments">
                    Lihat semua <?= $post['comment_count'] ?> komentar
                </a>
                <?php endif; ?>

                <div class="comments-preview">
                    <div class="comments-list" data-post-id="<?= $post['post_id'] ?>">
                        <?php foreach ($preview_comments as $c): ?>
                        <div class="comment-item">
                            <span class="username"><?= htmlspecialchars($c['username']) ?></span>
                            <?= htmlspecialchars($c['comment']) ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Comment form -->
                <form class="comment-form ajax-comment-form" data-post-id="<?= $post['post_id'] ?>">
                    <input type="text"
                           id="comment-input-<?= $post['post_id'] ?>"
                           class="comment-input"
                           placeholder="Tambahkan komentar..."
                           autocomplete="off">
                    <button type="submit" disabled>Kirim</button>
                </form>
            </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-user">
            <img src="/uploads/avatars/<?= htmlspecialchars($currentUser['avatar']) ?>" alt="avatar">
            <div class="info">
                <strong><?= htmlspecialchars($currentUser['username']) ?></strong>
                <span><?= htmlspecialchars($currentUser['full_name']) ?></span>
            </div>
        </div>

        <?php if (!empty($suggestions)): ?>
        <div class="sidebar-title">Saran untuk kamu</div>
        <?php foreach ($suggestions as $s): ?>
        <div class="suggest-item">
            <a href="/pages/profile.php?user=<?= urlencode($s['username']) ?>">
                <img src="/uploads/avatars/<?= htmlspecialchars($s['avatar']) ?>" alt="avatar">
            </a>
            <div class="info">
                <a href="/pages/profile.php?user=<?= urlencode($s['username']) ?>">
                    <strong><?= htmlspecialchars($s['username']) ?></strong>
                </a>
                <span><?= htmlspecialchars($s['full_name']) ?></span>
            </div>
            <button class="btn-follow" data-user-id="<?= $s['id'] ?>">Ikuti</button>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </aside>
</div>

<?php require_once 'includes/footer.php'; ?>
