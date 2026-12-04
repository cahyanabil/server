<?php
session_start();
require_once '../includes/auth.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$uid     = (int) $_SESSION['user_id'];
$post_id = (int) ($_POST['post_id'] ?? 0);
$comment = trim($_POST['comment'] ?? '');

if (!$post_id || empty($comment)) {
    echo json_encode(['success' => false]);
    exit;
}

// Validate post exists
$chk = $conn->prepare('SELECT id FROM posts WHERE id = ?');
$chk->bind_param('i', $post_id);
$chk->execute();
if (!$chk->get_result()->num_rows) {
    echo json_encode(['success' => false, 'message' => 'Post not found']);
    exit;
}

$stmt = $conn->prepare('INSERT INTO comments (user_id, post_id, comment) VALUES (?, ?, ?)');
$stmt->bind_param('iis', $uid, $post_id, $comment);

if ($stmt->execute()) {
    echo json_encode([
        'success'  => true,
        'username' => $currentUser['username'],
        'comment'  => $comment,
    ]);
} else {
    echo json_encode(['success' => false]);
}
