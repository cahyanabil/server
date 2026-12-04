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

if (!$post_id) {
    echo json_encode(['success' => false]);
    exit;
}

// Toggle like
$check = $conn->prepare('SELECT id FROM likes WHERE user_id = ? AND post_id = ?');
$check->bind_param('ii', $uid, $post_id);
$check->execute();
$exists = $check->get_result()->num_rows > 0;

if ($exists) {
    $conn->prepare('DELETE FROM likes WHERE user_id = ? AND post_id = ?')
         ->bind_param('ii', $uid, $post_id);
    // Re-prepare for execute
    $del = $conn->prepare('DELETE FROM likes WHERE user_id = ? AND post_id = ?');
    $del->bind_param('ii', $uid, $post_id);
    $del->execute();
    $liked = false;
} else {
    $ins = $conn->prepare('INSERT INTO likes (user_id, post_id) VALUES (?, ?)');
    $ins->bind_param('ii', $uid, $post_id);
    $ins->execute();
    $liked = true;
}

$likes = (int) $conn->query("SELECT COUNT(*) FROM likes WHERE post_id = $post_id")->fetch_row()[0];

echo json_encode(['success' => true, 'liked' => $liked, 'likes' => $likes]);
