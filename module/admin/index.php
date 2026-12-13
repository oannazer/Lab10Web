<?php $user = Auth::user(); ?>
<section class="page-heading"><h1>Panel admin</h1><p>Route ini hanya dibuka setelah server memastikan role akun bernilai admin.</p></section>
<section class="panel data-card auth-profile-card">
    <span class="feature-number">HAK AKSES ADMIN</span>
    <h2>Pengelolaan aplikasi</h2>
    <p>Akses diterima untuk <?= e($user['nama'] ?? '') ?>.</p>
    <p>Role diperiksa oleh front controller sebelum halaman ini dimuat. Menu yang disembunyikan tidak digunakan sebagai satu-satunya pengaman.</p>
    <a class="button button-primary" href="<?= e(url('dashboard/index')) ?>">Kembali ke dashboard</a>
</section>
