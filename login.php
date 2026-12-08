<?php
session_start();
require_once 'includes/db.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: ' . appUrl('index.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? '');
    $password   = $_POST['password'] ?? '';

    if (empty($identifier) || empty($password)) {
        $error = 'Isi semua field.';
    } else {
        // Allow login via username or email
        $stmt = $conn->prepare(
            'SELECT id, password FROM users WHERE username = ? OR email = ? LIMIT 1'
        );
        $stmt->bind_param('ss', $identifier, $identifier);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                header('Location: ' . appUrl('index.php'));
                exit;
            } else {
                $error = 'Password salah.';
            }
        } else {
            $error = 'Username atau email tidak ditemukan.';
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
    <title>Login · Instagramku</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="auth-page">
    <div style="display:flex;flex-direction:column;align-items:center;gap:10px;width:100%;max-width:350px;">
        <div class="auth-box">
            <div class="auth-logo">
                <h1>Instagramku</h1>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <div class="form-group">
                    <input type="text" name="identifier" placeholder="Username atau Email"
                           value="<?= htmlspecialchars($_POST['identifier'] ?? '') ?>" required autofocus>
                </div>
                <div class="form-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit" class="btn-primary">Masuk</button>
            </form>
        </div>

        <div class="auth-footer">
            Belum punya akun? <a href="register.php">Daftar</a>
        </div>
    </div>
</div>
</body>
</html>
