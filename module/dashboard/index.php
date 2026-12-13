<?php $user = Auth::user(); ?>
<section class="page-heading">
    <h1>Dashboard akun</h1>
    <p>Status login tersimpan pada session PHP. Route ini memeriksa autentikasi di sisi server.</p>
</section>
<section class="panel data-card auth-profile-card">
    <span class="feature-number">SESSION AKTIF</span>
    <h2>Selamat datang, <?= e($user['nama'] ?? '') ?></h2>
    <dl>
        <dt>Nama</dt><dd><?= e($user['nama'] ?? '') ?></dd>
        <dt>Email</dt><dd><?= e($user['email'] ?? '') ?></dd>
        <dt>Role</dt><dd><span class="status-pill"><?= e($user['role'] ?? '') ?></span></dd>
    </dl>
    <div class="hero-actions">
        <a class="button" href="<?= e(url('profile/index')) ?>">Lihat profil</a>
        <?php if (Auth::hasRole('admin')): ?><a class="button" href="<?= e(url('admin/index')) ?>">Panel admin</a><?php endif; ?>
        <form method="post" action="<?= e(url('auth/logout')) ?>"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><button class="button button-danger" type="submit">Logout</button></form>
    </div>
</section>
