<?php
if (Auth::check()) {
    redirect(url('dashboard'));
}
$errors = [];
$nama = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $nama = post_string('nama');
    $email = post_string('email');
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $konfirmasi = is_string($_POST['konfirmasi'] ?? null) ? $_POST['konfirmasi'] : '';

    if ($nama === '' || mb_strlen($nama, 'UTF-8') > 100) {
        $errors[] = 'Nama wajib diisi dan maksimal 100 karakter.';
    }
    if (!validasiEmail($email) || mb_strlen($email, 'UTF-8') > 100) {
        $errors[] = 'Format email tidak valid.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password minimal 8 karakter.';
    }
    if ($password !== $konfirmasi) {
        $errors[] = 'Konfirmasi password tidak sama.';
    }

    if (!$errors) {
        try {
            if (Auth::findByEmail($email)) {
                $errors[] = 'Email sudah terdaftar.';
            } elseif (Auth::register($nama, $email, $password)) {
                flash_set('success', 'Registrasi berhasil. Silakan login.');
                redirect(url('login'));
            } else {
                $errors[] = 'Registrasi gagal. Silakan coba kembali.';
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'Registrasi gagal. Pastikan migrasi database Praktikum 11 sudah dijalankan.';
        }
    }
}
?>
<section>
 <h2>Registrasi Pengguna</h2>
 <?php foreach ($errors as $err): ?><div class="flash error"><?= e($err) ?></div><?php endforeach; ?>
 <form method="post" action="<?= e(url('register')) ?>">
  <?= csrf_field() ?>
  <div class="form-group"><label>Nama</label><input type="text" name="nama" maxlength="100" value="<?= e($nama) ?>" required></div>
  <div class="form-group"><label>Email</label><input type="email" name="email" maxlength="100" value="<?= e($email) ?>" required></div>
  <div class="form-group"><label>Password (minimal 8 karakter)</label><input type="password" name="password" minlength="8" required></div>
  <div class="form-group"><label>Konfirmasi Password</label><input type="password" name="konfirmasi" minlength="8" required></div>
  <button class="btn" type="submit">Daftar</button>
 </form>
 <p><a href="<?= e(url('login')) ?>">Sudah punya akun? Login</a></p>
</section>
