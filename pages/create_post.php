<?php
$pageTitle = 'Buat Postingan';
require_once '../includes/header.php';
requireLogin();

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $caption = trim($_POST['caption'] ?? '');

    if (empty($_FILES['image']['tmp_name'])) {
        $error = 'Pilih gambar terlebih dahulu.';
    } else {
        $file     = $_FILES['image'];
        $allowed  = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize  = 5 * 1024 * 1024; // 5 MB

        $finfo    = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, $allowed)) {
            $error = 'Format gambar tidak didukung. Gunakan JPG, PNG, GIF, atau WEBP.';
        } elseif ($file['size'] > $maxSize) {
            $error = 'Ukuran file maksimal 5 MB.';
        } else {
            $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = uniqid('post_', true) . '.' . strtolower($ext);
            $dest     = __DIR__ . '/..uploads/posts/' . $filename;

            if (move_uploaded_file($file['tmp_name'], $dest)) {
                $uid  = (int) $_SESSION['user_id'];
                $stmt = $conn->prepare(
                    'INSERT INTO posts (user_id, image, caption) VALUES (?, ?, ?)'
                );
                $stmt->bind_param('iss', $uid, $filename, $caption);

                if ($stmt->execute()) {
                    header('Location: ' . appUrl('index.php'));
                    exit;
                } else {
                    $error = 'Gagal menyimpan postingan.';
                    unlink($dest);
                }
            } else {
                $error = 'Gagal mengupload gambar.';
            }
        }
    }
}
?>

<div class="create-post-container">
    <h2>Buat Postingan Baru</h2>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <!-- Upload area -->
        <div class="upload-area" id="uploadArea">
            <i class="fa fa-image"></i>
            <p>Klik untuk memilih foto</p>
            <p style="font-size:.8rem;color:#aaa;margin-top:4px;">JPG, PNG, GIF, WEBP · Maks. 5 MB</p>
        </div>
        <input type="file" name="image" id="postImage" accept="image/*" style="display:none" required>
        <img id="imagePreview" src="" alt="preview">

        <textarea name="caption" class="caption-input" placeholder="Tulis caption…"><?= htmlspecialchars($_POST['caption'] ?? '') ?></textarea>

        <button type="submit" class="btn-primary" style="margin-top:12px;">Bagikan</button>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
