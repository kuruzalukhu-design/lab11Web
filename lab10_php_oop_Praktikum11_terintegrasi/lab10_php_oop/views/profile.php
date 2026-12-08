<?php
Auth::requireLogin();
$user = Auth::user();
?>
<section>
 <h2>Profil Pengguna</h2>
 <p><strong>Nama:</strong> <?= e($user['nama']) ?></p>
 <p><strong>Email:</strong> <?= e($user['email']) ?></p>
 <p><strong>Role:</strong> <?= e($user['role'] ?? 'user') ?></p>
</section>
