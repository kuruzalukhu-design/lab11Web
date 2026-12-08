# Praktikum 11 – Autentikasi dan Manajemen Sesi PHP

## Integrasi dengan Praktikum 10
Project ini melanjutkan aplikasi `lab10_php_oop` sebelumnya. Struktur `modules/`, `templates/`, `config/database.php`, `helpers/`, PDO, CRUD, dan router whitelist tetap dipertahankan.

## Fitur tambahan
- Class `Auth` untuk autentikasi dan session.
- Registrasi dengan validasi nama, email, password minimal 8 karakter, dan konfirmasi password.
- Password disimpan menggunakan `password_hash()` dan diverifikasi dengan `password_verify()`.
- Session diregenerasi setelah login dan dihapus saat logout.
- Role `user` dan `admin`.
- Halaman profil dan halaman khusus admin.
- Route registrasi, profil, dan admin.

## Persiapan database
1. Backup database `latihan_oop` melalui phpMyAdmin.
2. Buka database `latihan_oop`.
3. Buka tab SQL.
4. Jalankan isi file `sql/praktikum11_migration.sql`.
5. Akun lama akan mendapat role `user` secara otomatis.
6. Untuk menetapkan akun admin, jalankan SQL berikut dan sesuaikan email:
   ```sql
   UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
   ```

Project memakai konfigurasi PDO yang sudah ada di `config/database.php`. Jangan mengimpor ulang `sql/db_latihan.sql` ke database yang berisi data karena file tersebut memiliki perintah DROP TABLE.

## Route
| Route | Keterangan |
|---|---|
| `index.php?page=login` | Login |
| `index.php?page=register` | Registrasi |
| `index.php?page=dashboard` | Dashboard (login wajib) |
| `index.php?page=user/list` | Daftar pengguna (login wajib) |
| `index.php?page=user/add` | Tambah pengguna (login wajib) |
| `index.php?page=user/edit&id=1` | Edit pengguna (login wajib) |
| `index.php?page=profile` | Profil (login wajib) |
| `index.php?page=admin` | Halaman admin (role admin) |
| `index.php?page=logout` | Logout melalui POST + CSRF |

## Cara menjalankan
1. Salin folder `lab10_php_oop` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL melalui XAMPP.
3. Pastikan database `latihan_oop` tersedia dan konfigurasi di `config/database.php` sesuai.
4. Jalankan migrasi database seperti langkah di atas.
5. Buka `http://localhost/lab10_php_oop/index.php?page=register`.
6. Buat akun baru, kemudian login.

## Skenario uji
- Registrasi dengan data kosong atau email tidak valid harus ditolak.
- Password kurang dari 8 karakter harus ditolak.
- Konfirmasi password berbeda harus ditolak.
- Email yang sudah digunakan harus ditolak.
- Registrasi valid harus berhasil dan role otomatis `user`.
- Password tersimpan dalam bentuk hash.
- Login dengan password salah harus ditolak.
- Login benar membuka dashboard.
- Dashboard tanpa login harus mengarahkan pengguna ke login.
- Refresh dashboard mempertahankan session.
- Logout mengakhiri session.
- Route tidak terdaftar menampilkan halaman 404.
- Akun role `user` tidak dapat membuka halaman admin (403).
- Akun role `admin` dapat membuka halaman admin.

## Catatan
Pengujian browser dan database tetap perlu dilakukan di komputer yang menjalankan XAMPP. Paket ini tidak mengandung database aktif atau screenshot hasil uji.
