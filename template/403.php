<section class="panel narrow empty-page">
    <h1>Akses ditolak</h1>
    <p>Akun ini tidak memiliki role admin untuk membuka halaman tersebut.</p>
    <p>Role saat ini: <strong><?= e(Auth::user()['role'] ?? 'tidak diketahui') ?></strong></p>
    <a class="button button-primary" href="<?= e(url('dashboard/index')) ?>">Kembali ke dashboard</a>
</section>
