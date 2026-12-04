<?php
session_start();
require_once '../includes/auth.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false]);
    exit;
}

$uid     = (int) $_SESSION['user_id'];
$user_id = (int) ($_POST['user_id'] ?? 0);

if (!$user_id || $user_id === $uid) {
    echo json_encode(['success' => false]);
    exit;
}

$check = $conn->prepare('SELECT id FROM follows WHERE follower_id = ? AND following_id = ?');
$check->bind_param('ii', $uid, $user_id);
$check->execute();
$exists = $check->get_result()->num_rows > 0;

if ($exists) {
    $del = $conn->prepare('DELETE FROM follows WHERE follower_id = ? AND following_id = ?');
    $del->bind_param('ii', $uid, $user_id);
    $del->execute();
    $following = false;
} else {
    $ins = $conn->prepare('INSERT INTO follows (follower_id, following_id) VALUES (?, ?)');
    $ins->bind_param('ii', $uid, $user_id);
    $ins->execute();
    $following = true;
}

echo json_encode(['success' => true, 'following' => $following]);
