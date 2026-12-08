<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/auth.php';
$currentUser = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="<?= htmlspecialchars(appUrl(''), ENT_QUOTES, 'UTF-8') ?>">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' · Instagramku' : 'Instagramku' ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<?php if (isLoggedIn()): ?>
<nav class="navbar">
    <div class="nav-container">
        <!-- Logo -->
        <a href="index.php" class="nav-logo">
            <span class="logo-text">Instagramku</span>
        </a>

        <!-- Search -->
        <div class="nav-search">
            <i class="fa fa-search"></i>
            <input type="text" placeholder="Cari..." id="searchInput" autocomplete="off">
        </div>

        <!-- Nav Icons -->
        <div class="nav-icons">
            <a href="index.php" title="Beranda"><i class="fa fa-home"></i></a>
            <a href="pages/create_post.php" title="Buat Postingan"><i class="fa fa-plus-square"></i></a>
            <a href="pages/profile.php?user=<?= urlencode($currentUser['username']) ?>" class="nav-avatar" title="Profil">
                <img src="uploads/avatars/<?= htmlspecialchars($currentUser['avatar']) ?>" alt="avatar">
            </a>
            <a href="pages/logout.php" title="Keluar"><i class="fa fa-sign-out-alt"></i></a>
        </div>
    </div>
</nav>
<?php endif; ?>
<main class="main-content">
