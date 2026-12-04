# Instagramku — Instagram Clone

Clone Instagram sederhana dibangun dengan **PHP**, **MySQL**, **HTML**, dan **CSS** murni.

## Fitur

| Fitur | Keterangan |
|---|---|
| Register | Daftar dengan email, username, nama, password |
| Login | Login pakai username atau email |
| Feed | Timeline postingan dari akun yang diikuti |
| Buat Postingan | Upload foto + caption |
| Like | Toggle like dengan AJAX (tanpa reload) |
| Komentar | Komentar live via AJAX + detail post |
| Follow / Unfollow | Ikuti pengguna lain |
| Profil | Grid foto, statistik, edit profil + ganti avatar |
| Logout | Hapus sesi |

## Struktur Folder

```
clone instagram/
├── index.php               ← Feed utama
├── login.php
├── register.php
├── database.sql            ← Skema database
├── .htaccess
├── includes/
│   ├── db.php              ← Koneksi database
│   ├── auth.php            ← Helper autentikasi
│   ├── header.php
│   └── footer.php
├── pages/
│   ├── create_post.php
│   ├── post_detail.php
│   ├── profile.php
│   ├── edit_profile.php
│   ├── like.php            ← API endpoint (AJAX)
│   ├── comment.php         ← API endpoint (AJAX)
│   ├── follow.php          ← API endpoint (AJAX)
│   └── logout.php
├── assets/
│   ├── css/style.css
│   └── js/app.js
└── uploads/
    ├── posts/
    └── avatars/
```

## Cara Install

### Kebutuhan
- PHP >= 7.4
- MySQL / MariaDB
- Web server (XAMPP / Laragon / Wamp)

### Langkah

1. **Copy folder** ini ke `htdocs` (XAMPP) atau `www` (Laragon).

2. **Import database**  
   Buka phpMyAdmin → New Database → Import file `database.sql`.

3. **Konfigurasi DB**  
   Edit `includes/db.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');       // sesuaikan
   define('DB_PASS', '');           // sesuaikan
   define('DB_NAME', 'instagram_clone');
   ```

4. **Buat default avatar**  
   Kunjungi: `http://localhost/clone%20instagram/setup_default_avatar.php`  
   Lalu hapus file tersebut.

5. **Pastikan folder writable**  
   `uploads/posts/` dan `uploads/avatars/` harus bisa ditulis PHP.

6. **Buka browser**  
   `http://localhost/clone%20instagram/`

## Catatan Keamanan

- Password di-hash dengan `password_hash()` (bcrypt).
- Semua input di-escape dengan `htmlspecialchars()`.
- Query menggunakan prepared statements (mencegah SQL Injection).
- Upload file divalidasi MIME type, bukan hanya ekstensi.
- `.htaccess` melarang akses langsung ke folder `includes/` dan PHP di `uploads/`.
