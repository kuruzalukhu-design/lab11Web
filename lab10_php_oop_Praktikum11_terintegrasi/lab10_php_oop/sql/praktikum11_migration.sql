-- MIGRASI PRAKTIKUM 11
-- Backup database terlebih dahulu sebelum menjalankan SQL ini.
-- Tabel users project Praktikum 10 sudah memiliki kolom password berisi password hash.
-- Tambahkan role; semua akun lama otomatis menjadi user.
ALTER TABLE users
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- Setelah membuat/menentukan akun admin, ubah role akun tersebut secara manual.
-- Contoh (ganti email dengan email akun admin yang benar):
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';

-- Pastikan email tetap unik (pada project sebelumnya sudah memiliki UNIQUE).
