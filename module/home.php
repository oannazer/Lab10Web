<section class="hero">
    <h1>PHP OOP, Modular, dan Autentikasi</h1>
    <p>Project Praktikum 10 dilanjutkan dengan registrasi, verifikasi password, session PHP, profil, dan hak akses server.</p>
    <div class="hero-actions"><a class="button button-primary" href="<?= e(url(Auth::check() ? 'dashboard/index' : 'auth/register')) ?>"><?= Auth::check() ? 'Buka dashboard akun' : 'Buat akun' ?></a><a class="button" href="<?= e(url('barang/index')) ?>">Buka CRUD barang</a></div>
</section>
<section class="card-grid">
    <a class="panel feature-card" href="<?= e(url('oop/mobil')) ?>"><span class="feature-number">01</span><h2>Class dan Object</h2><p>Mobil, Mahasiswa, Produk, constructor, method, dan visibility.</p></a>
    <a class="panel feature-card" href="<?= e(url('form/demo')) ?>"><span class="feature-number">02</span><h2>Class Form</h2><p>Field text, password, date, textarea, select, radio, dan checkbox.</p></a>
    <a class="panel feature-card" href="<?= e(url(Auth::hasRole('admin') ? 'database/users' : 'auth/register')) ?>"><span class="feature-number">03</span><h2>Class Database</h2><p>Koneksi MySQLi dan prepared statement untuk data akun.</p></a>
    <a class="panel feature-card" href="<?= e(url('artikel/index')) ?>"><span class="feature-number">04</span><h2>Aplikasi Modular</h2><p>Module artikel dan kategori dengan operasi tambah, ubah, dan hapus.</p></a>
    <a class="panel feature-card" href="<?= e(url(Auth::check() ? 'dashboard/index' : 'auth/login')) ?>"><span class="feature-number">05</span><h2>Autentikasi dan Session</h2><p>Login, logout, profil, route terlindungi, dan role admin.</p></a>
</section>
<section class="panel callout"><div><h2>Integrasi CRUD praktikum sebelumnya</h2><p>Inventaris barang menggunakan kembali database latihan1 dan data_barang. Struktur baru memakai class Database dan halaman modul.</p></div><a class="button button-outline" href="<?= e(url('barang/index')) ?>">Lihat inventaris</a></section>
