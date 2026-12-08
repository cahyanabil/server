<?php
session_start();
require_once 'includes/db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: ' . appUrl('index.php'));
    exit;
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email     = trim($_POST['email']     ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $username  = trim($_POST['username']  ?? '');
    $password  = $_POST['password']       ?? '';

    // Validation
    if (empty($email) || empty($full_name) || empty($username) || empty($password)) {
        $error = 'Semua field harus diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($username) < 3 || strlen($username) > 30) {
        $error = 'Username harus 3–30 karakter.';
    } elseif (!preg_match('/^[a-zA-Z0-9_.]+$/', $username)) {
        $error = 'Username hanya boleh huruf, angka, titik, dan underscore.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        // Check duplicate
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? OR username = ?');
        $stmt->bind_param('ss', $email, $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = 'Email atau username sudah digunakan.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $ins = $conn->prepare(
                'INSERT INTO users (email, full_name, username, password) VALUES (?, ?, ?, ?)'
            );
            $ins->bind_param('ssss', $email, $full_name, $username, $hashed);

            if ($ins->execute()) {
                $success = 'Akun berhasil dibuat! <a href="login.php">Masuk sekarang</a>.';
            } else {
                $error = 'Terjadi kesalahan. Coba lagi.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <base href="<?= htmlspecialchars(appUrl(''), ENT_QUOTES, 'UTF-8') ?>">
    <title>Daftar · Instagramku</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="auth-page">
    <div style="display:flex;flex-direction:column;align-items:center;gap:10px;width:100%;max-width:350px;">
        <div class="auth-box">
            <div class="auth-logo">
                <h1>Instagramku</h1>
                <p style="color:var(--muted);font-size:.9rem;margin-top:6px;">
                    Daftar untuk melihat foto dari teman-temanmu.
                </p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <div class="form-group">
                    <input type="email" name="email" placeholder="Email"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <input type="text" name="full_name" placeholder="Nama Lengkap"
                           value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <input type="text" name="username" placeholder="Username"
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit" class="btn-primary">Daftar</button>
            </form>

            <p style="font-size:.78rem;color:var(--muted);text-align:center;margin-top:16px;line-height:1.5;">
                Dengan mendaftar, kamu menyetujui <strong>Ketentuan Layanan</strong> kami.
            </p>
        </div>

        <div class="auth-footer">
            Sudah punya akun? <a href="login.php">Masuk</a>
        </div>
    </div>
</div>
</body>
</html>
