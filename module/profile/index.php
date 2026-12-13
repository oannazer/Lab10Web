<?php $user = Auth::user(); ?>
<section class="page-heading"><h1>Profil pengguna</h1><p>Informasi profil dibaca dari data pengguna yang disimpan di session.</p></section>
<section class="panel data-card auth-profile-card">
    <h2><?= e($user['nama'] ?? '') ?></h2>
    <dl><dt>Nama</dt><dd><?= e($user['nama'] ?? '') ?></dd><dt>Email</dt><dd><?= e($user['email'] ?? '') ?></dd><dt>Role</dt><dd><span class="status-pill"><?= e($user['role'] ?? '') ?></span></dd></dl>
    <p class="hero-actions"><a class="button button-primary" href="<?= e(url('dashboard/index')) ?>">Kembali ke dashboard</a></p>
</section>
