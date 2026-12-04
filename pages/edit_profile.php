<?php
$pageTitle = 'Edit Profil';
require_once '../includes/header.php';
requireLogin();

$uid   = (int) $_SESSION['user_id'];
$user  = $currentUser;
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $bio       = trim($_POST['bio']       ?? '');
    $avatar    = $user['avatar'];

    if (empty($full_name)) {
        $error = 'Nama lengkap tidak boleh kosong.';
    } else {
        // Handle avatar upload
        if (!empty($_FILES['avatar']['tmp_name'])) {
            $file    = $_FILES['avatar'];
            $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
            $finfo   = finfo_open(FILEINFO_MIME_TYPE);
            $mime    = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if (!in_array($mime, $allowed)) {
                $error = 'Format foto profil tidak didukung.';
            } elseif ($file['size'] > 2 * 1024 * 1024) {
                $error = 'Foto profil maksimal 2 MB.';
            } else {
                $ext    = pathinfo($file['name'], PATHINFO_EXTENSION);
                $newAvt = 'avatar_' . $uid . '_' . time() . '.' . strtolower($ext);
                $dest   = __DIR__ . '/../uploads/avatars/' . $newAvt;

                if (move_uploaded_file($file['tmp_name'], $dest)) {
                    // Delete old avatar (unless default)
                    if ($user['avatar'] !== 'default.png') {
                        $old = __DIR__ . '/../uploads/avatars/' . $user['avatar'];
                        if (file_exists($old)) unlink($old);
                    }
                    $avatar = $newAvt;
                } else {
                    $error = 'Gagal mengupload foto profil.';
                }
            }
        }

        if (!$error) {
            $stmt = $conn->prepare(
                'UPDATE users SET full_name = ?, bio = ?, avatar = ? WHERE id = ?'
            );
            $stmt->bind_param('sssi', $full_name, $bio, $avatar, $uid);
            if ($stmt->execute()) {
                $success = 'Profil berhasil diperbarui.';
                // Refresh user data
                $user['full_name'] = $full_name;
                $user['bio']       = $bio;
                $user['avatar']    = $avatar;
            } else {
                $error = 'Gagal menyimpan perubahan.';
            }
        }
    }
}
?>

<div class="container" style="max-width:600px;">
    <h2 style="font-size:1.1rem;font-weight:600;margin-bottom:24px;">Edit Profil</h2>

    <?php if ($error):   ?><div class="alert alert-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div style="display:flex;align-items:center;gap:16px;margin-bottom:24px;">
            <img src="/uploads/avatars/<?= htmlspecialchars($user['avatar']) ?>"
                 alt="avatar"
                 id="avatarPreview"
                 style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:2px solid var(--border);">
            <label style="cursor:pointer;color:var(--primary);font-weight:600;font-size:.9rem;">
                Ganti Foto Profil
                <input type="file" name="avatar" id="avatarInput" accept="image/*" style="display:none">
            </label>
        </div>

        <div class="form-group" style="margin-bottom:12px;">
            <label style="font-size:.88rem;font-weight:600;display:block;margin-bottom:4px;">Nama Lengkap</label>
            <input type="text" name="full_name"
                   value="<?= htmlspecialchars($user['full_name']) ?>"
                   style="width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:4px;font-size:.9rem;outline:none;"
                   required>
        </div>

        <div class="form-group" style="margin-bottom:20px;">
            <label style="font-size:.88rem;font-weight:600;display:block;margin-bottom:4px;">Bio</label>
            <textarea name="bio"
                      style="width:100%;min-height:80px;padding:10px 12px;border:1px solid var(--border);border-radius:4px;font-size:.9rem;outline:none;resize:vertical;"
            ><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
        </div>

        <button type="submit" class="btn-primary">Simpan Perubahan</button>
    </form>
</div>

<script>
document.getElementById('avatarInput').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => document.getElementById('avatarPreview').src = e.target.result;
    reader.readAsDataURL(file);
});
</script>

<?php require_once '../includes/footer.php'; ?>
