<aside class="sidebar">
    <h3>Menu Navigasi</h3>
    <ul>
        <?php if (Auth::check()): ?>
            <li><a href="<?= e(url('dashboard')) ?>">Dashboard</a></li>
            <li><a href="<?= e(url('user/list')) ?>">Data Pengguna</a></li>
            <li><a href="<?= e(url('user/add')) ?>">Tambah Pengguna</a></li>
            <li><a href="<?= e(url('profile')) ?>">Profil</a></li>
            <?php if (Auth::hasRole('admin')): ?>
                <li><a href="<?= e(url('admin')) ?>">Halaman Admin</a></li>
            <?php endif; ?>
            <li>
                <form method="post" action="<?= e(url('logout')) ?>">
                    <?= csrf_field() ?>
                    <button class="btn link" type="submit">Logout</button>
                </form>
            </li>
        <?php else: ?>
            <li><a href="<?= e(url('login')) ?>">Login</a></li>
            <li><a href="<?= e(url('register')) ?>">Registrasi</a></li>
        <?php endif; ?>
    </ul>
</aside>
