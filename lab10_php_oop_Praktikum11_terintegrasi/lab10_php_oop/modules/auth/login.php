<?php
if (Auth::check()) {
    redirect(url('dashboard'));
}
$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $email = post_string('email');
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    if (!validasiEmail($email) || $password === '') {
        $errors[] = 'Email dan password wajib diisi dengan benar.';
    } else {
        try {
            if (Auth::login($email, $password)) {
                flash_set('success', 'Login berhasil. Selamat datang, ' . $_SESSION['user']['nama'] . '!');
                redirect(url('dashboard'));
            }
            $errors[] = 'Email atau password salah.';
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $errors[] = 'Terjadi kesalahan saat login. Periksa konfigurasi database.';
        }
    }
}
?>
<section>
 <h2>Login</h2>
 <?php foreach ($errors as $err): ?><div class="flash error"><?= e($err) ?></div><?php endforeach; ?>
 <form method="post" action="<?= e(url('login')) ?>">
  <?= csrf_field() ?>
  <div class="form-group"><label>Email</label><input type="email" name="email" value="<?= e($email) ?>" required></div>
  <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
  <button class="btn" type="submit">Masuk</button>
 </form>
 <p><a href="<?= e(url('register')) ?>">Belum punya akun? Registrasi</a></p>
</section>
