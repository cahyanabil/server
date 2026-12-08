<?php
require_once '../includes/header.php';
requireLogin();

$username = trim($_GET['user'] ?? '');
$uid      = (int) $_SESSION['user_id'];

if (!$username) {
    header('Location: ' . appUrl('index.php'));
    exit;
}

// Fetch profile user
$stmt = $conn->prepare('SELECT * FROM users WHERE username = ?');
$stmt->bind_param('s', $username);
$stmt->execute();
$profile = $stmt->get_result()->fetch_assoc();

if (!$profile) {
    echo '<div class="container"><p class="text-muted mt-3">Pengguna tidak ditemukan.</p></div>';
    require_once '../includes/footer.php';
    exit;
}

$pageTitle = $profile['username'];
$pid = (int) $profile['id'];

// Stats
$post_count     = $conn->query("SELECT COUNT(*) FROM posts WHERE user_id = $pid")->fetch_row()[0];
$follower_count = $conn->query("SELECT COUNT(*) FROM follows WHERE following_id = $pid")->fetch_row()[0];
$following_count= $conn->query("SELECT COUNT(*) FROM follows WHERE follower_id  = $pid")->fetch_row()[0];
$is_following   = $conn->query("SELECT 1 FROM follows WHERE follower_id=$uid AND following_id=$pid")->num_rows > 0;
$is_own_profile = ($uid === $pid);

// Posts
$posts = $conn->query("
    SELECT id, image,
           (SELECT COUNT(*) FROM likes    WHERE post_id = posts.id) AS likes,
           (SELECT COUNT(*) FROM comments WHERE post_id = posts.id) AS comments
    FROM posts
    WHERE user_id = $pid
    ORDER BY created_at DESC
")->fetch_all(MYSQLI_ASSOC);
?>

<!-- Profile Header -->
<div class="profile-header">
    <div class="profile-avatar-wrap">
        <img src="uploads/avatars/<?= htmlspecialchars($profile['avatar']) ?>"
             alt="avatar" class="profile-avatar">
    </div>
    <div class="profile-info">
        <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
            <h2><?= htmlspecialchars($profile['username']) ?></h2>
            <?php if ($is_own_profile): ?>
                <a href="pages/edit_profile.php" class="btn-outline">Edit Profil</a>
            <?php else: ?>
                <button class="btn-follow<?= $is_following ? ' following' : '' ?> btn-outline"
                        data-user-id="<?= $pid ?>">
                    <?= $is_following ? 'Berhenti Ikuti' : 'Ikuti' ?>
                </button>
            <?php endif; ?>
        </div>

        <div class="profile-stats">
            <div class="stat-item">
                <strong><?= $post_count ?></strong>
                <span>postingan</span>
            </div>
            <div class="stat-item">
                <strong><?= $follower_count ?></strong>
                <span>pengikut</span>
            </div>
            <div class="stat-item">
                <strong><?= $following_count ?></strong>
                <span>mengikuti</span>
            </div>
        </div>

        <div class="profile-bio">
            <strong><?= htmlspecialchars($profile['full_name']) ?></strong><br>
            <?= nl2br(htmlspecialchars($profile['bio'] ?? '')) ?>
        </div>
    </div>
</div>

<!-- Post Grid -->
<?php if (empty($posts)): ?>
    <div class="empty-state">
        <i class="fa fa-camera"></i>
        <h3>Belum ada postingan</h3>
    </div>
<?php else: ?>
<div class="profile-grid">
    <?php foreach ($posts as $p): ?>
    <a href="pages/post_detail.php?id=<?= $p['id'] ?>" class="profile-grid-item">
        <img src="uploads/posts/<?= htmlspecialchars($p['image']) ?>" alt="post" loading="lazy">
        <div class="profile-grid-overlay">
            <span><i class="fa fa-heart"></i> <?= $p['likes'] ?></span>
            <span><i class="fa fa-comment"></i> <?= $p['comments'] ?></span>
        </div>
    </a>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
