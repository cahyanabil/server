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
- PHP >= 7.4 dengan ekstensi `mysqli`
- MySQL atau MariaDB
- Apache dengan `mod_rewrite` dan `AllowOverride All` (atau server lokal setara)

### Langkah

1. **Pasang paket server** pada Ubuntu (contoh):
   ```bash
   sudo apt update
   sudo apt install apache2 php libapache2-mod-php php-mysqli mariadb-server
   sudo a2enmod rewrite
   sudo systemctl restart apache2
   ```

2. **Deploy aplikasi** ke document root Apache, misalnya `/var/www/html/instagramku`, lalu pastikan konfigurasi virtual host mengizinkan `.htaccess` (`AllowOverride All`).

3. **Buat database dan akun aplikasi** di MariaDB/MySQL. Gunakan akun khusus aplikasi, bukan `root`:
   ```sql
   CREATE DATABASE instagram_clone CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'instagram_app'@'localhost' IDENTIFIED BY 'GANTI_DENGAN_PASSWORD_KUAT';
   GRANT ALL PRIVILEGES ON instagram_clone.* TO 'instagram_app'@'localhost';
   FLUSH PRIVILEGES;
   ```
   Import skema sebagai administrator database dengan `sudo mysql < database.sql` (atau melalui phpMyAdmin).

4. **Atur environment database** untuk proses Apache. Tambahkan ke konfigurasi VirtualHost (contoh `/etc/apache2/sites-available/000-default.conf`):
   ```apache
   SetEnv DB_HOST localhost
   SetEnv DB_PORT 3306
   SetEnv DB_NAME instagram_clone
   SetEnv DB_USER instagram_app
   SetEnv DB_PASS GANTI_DENGAN_PASSWORD_KUAT
   ```
   Sesuaikan `DB_HOST` dengan host database guru. `localhost` hanya benar jika MariaDB/MySQL berjalan pada mesin yang sama. Untuk database di mesin lain, server database harus menerima koneksi jaringan dan mengizinkan akun dari host aplikasi. Simpan password hanya di konfigurasi server dengan izin akses terbatas; jangan commit rahasia ke repositori. Setelah mengubah VirtualHost, jalankan `sudo systemctl reload apache2`.

5. **Pastikan folder upload tersedia dan writable** oleh user Apache (`www-data`): `uploads/posts/` dan `uploads/avatars/`.

6. **Buka aplikasi** melalui alamat situs atau IP server Apache.

## Catatan Keamanan

- Password di-hash dengan `password_hash()` (bcrypt).
- Semua input di-escape dengan `htmlspecialchars()`.
- Query menggunakan prepared statements (mencegah SQL Injection).
- Upload file divalidasi MIME type, bukan hanya ekstensi.
- `.htaccess` melarang akses langsung ke folder `includes/` dan PHP di `uploads/`.
