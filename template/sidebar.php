<p class="sidebar-title">DAFTAR LATIHAN</p>
<a href="<?= e(url('oop/mobil')) ?>">Class Mobil</a>
<a href="<?= e(url('oop/mahasiswa')) ?>">Latihan Mahasiswa</a>
<a href="<?= e(url('oop/produk')) ?>">Class Produk</a>
<a href="<?= e(url('form/demo')) ?>">Form dinamis</a>
<a href="<?= e(url('database/users')) ?>">Database users</a>
<p class="sidebar-title sidebar-spaced">MODUL APLIKASI</p>
<a href="<?= e(url('barang/index')) ?>">CRUD barang</a>
<a href="<?= e(url('artikel/index')) ?>">CRUD artikel</a>
<a href="<?= e(url('artikel/api-demo')) ?>">API artikel</a>
<a href="<?= e(url('kategori/index')) ?>">CRUD kategori</a>
<p class="sidebar-title sidebar-spaced">AKUN</p>
<?php if (Auth::check()): ?>
<a href="<?= e(url('dashboard/index')) ?>">Dashboard akun</a>
<a href="<?= e(url('profile/index')) ?>">Profil pengguna</a>
<?php if (Auth::hasRole('admin')): ?>
<a href="<?= e(url('admin/index')) ?>">Panel admin</a>
<a href="<?= e(url('database/users')) ?>">Kelola pengguna</a>
<?php endif; ?>
<?php else: ?>
<a href="<?= e(url('auth/login')) ?>">Login</a>
<a href="<?= e(url('auth/register')) ?>">Registrasi</a>
<?php endif; ?>
