# Praktikum 11 – Autentikasi dan Manajemen Sesi

## Catatan integrasi
File ini merupakan tambahan untuk base project Praktikum 10 yang memakai:
- PDO melalui `config/database.php` dan variabel `$pdo`
- Router `index.php?page=...`
- Folder `modules/`, `views/`, dan `templates/`

File autentikasi ini tidak mengganti class Database/Form maupun halaman CRUD lama.

## File tambahan
- `class/Auth.php`
- `modules/auth/register.php`
- `modules/auth/login.php`
- `modules/auth/logout.php`
- `views/profile.php`
- `views/admin.php`
- `sql/praktikum11_migration.sql`

## Database
Backup database terlebih dahulu. Periksa skema tabel `users`. Migration mengasumsikan kolom `password` lama masih ada dan berisi hash password PHP. Jalankan `sql/praktikum11_migration.sql` melalui phpMyAdmin setelah memastikan kondisi tersebut.

Registrasi baru menyimpan hash ke kolom `password` dan `password_hash` untuk menjaga kompatibilitas dengan skema lama. Role publik selalu `user`.

## Integrasi router
Di awal `index.php`, setelah `session_start()` dan file konfigurasi/helper dimuat, tambahkan:
```php
require_once __DIR__ . '/class/Auth.php';
```

Tambahkan route berikut ke array `$routes` yang sudah ada:
```php
'register' => ['file' => __DIR__ . '/modules/auth/register.php', 'title' => 'Registrasi', 'auth' => false],
'profile'  => ['file' => __DIR__ . '/views/profile.php', 'title' => 'Profil', 'auth' => true],
'admin'    => ['file' => __DIR__ . '/views/admin.php', 'title' => 'Admin', 'auth' => true],
```

Ganti route `login` dan `logout` yang sudah ada agar menunjuk ke:
```php
'login'  => ['file' => __DIR__ . '/modules/auth/login.php', 'title' => 'Login', 'auth' => false],
'logout' => ['file' => __DIR__ . '/modules/auth/logout.php', 'title' => 'Logout', 'auth' => true],
```

Pada pemeriksaan autentikasi router, gunakan `Auth::check()`:
```php
if ($route['auth'] && !Auth::check()) {
    $_SESSION['flash_auth'] = 'Silakan login terlebih dahulu.';
    header('Location: index.php?page=login');
    exit;
}
```

Untuk route `admin`, tambahkan pemeriksaan role sebelum memuat konten:
```php
if ($page === 'admin') {
    Auth::requireRole('admin');
}
```

Pertahankan semua route CRUD yang sudah ada. Jangan membuat path file berdasarkan input URL.

## Menu sidebar
Sesuaikan `templates/sidebar.php` dengan status autentikasi:
```php
<?php if (Auth::check()): ?>
    <a href="index.php?page=dashboard">Dashboard</a>
    <a href="index.php?page=user/list">Data Pengguna</a>
    <a href="index.php?page=profile">Profil</a>
    <?php if ((Auth::user()['role'] ?? '') === 'admin'): ?>
        <a href="index.php?page=admin">Halaman Admin</a>
    <?php endif; ?>
    <a href="index.php?page=logout">Logout</a>
<?php else: ?>
    <a href="index.php?page=login">Login</a>
    <a href="index.php?page=register">Registrasi</a>
<?php endif; ?>
```
Menu yang disembunyikan bukan pengganti pemeriksaan akses di server.

## Akun uji
Buat akun melalui halaman registrasi. Jangan mencantumkan password asli pada README atau repository publik. Untuk menguji role admin, ubah role akun uji melalui phpMyAdmin setelah registrasi:
```sql
UPDATE users SET role = 'admin' WHERE email = 'alamat-email-akun-uji';
```

## Skenario pengujian
1. Registrasi kosong atau email tidak valid ditolak.
2. Password kurang dari 8 karakter ditolak.
3. Konfirmasi password berbeda ditolak.
4. Email yang sudah terdaftar ditolak.
5. Registrasi valid berhasil dan password tersimpan sebagai hash.
6. Login dengan password salah ditolak.
7. Login benar membuka dashboard.
8. Dashboard tanpa login ditolak.
9. Refresh dashboard mempertahankan session.
10. Logout mengakhiri session.
11. Route tidak terdaftar menghasilkan 404.
12. Role user membuka halaman admin menghasilkan 403.

## Penting
Sebelum digunakan, integrasikan route ke `index.php` dan menu ke sidebar sesuai bagian di atas. Struktur project lengkap belum tersedia dalam paket ini sehingga integrasi final dan pengujian browser tetap perlu dilakukan pada komputer yang menjalankan XAMPP.
