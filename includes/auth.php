<?php
require_once __DIR__ . '/db.php';

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: ' . appUrl('login.php'));
        exit;
    }
}

function getCurrentUser(): ?array {
    global $conn;
    if (!isLoggedIn()) return null;

    $id   = (int) $_SESSION['user_id'];
    $stmt = $conn->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

function sanitize(string $input): string {
    return htmlspecialchars(strip_tags(trim($input)));
}
