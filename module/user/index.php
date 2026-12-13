<?php $users = $db->getAllUsers(); ?>
<section class="page-heading">
    <h1>Kelola pengguna</h1>
    <p>Halaman ini hanya tersedia untuk admin. Buat akun melalui registrasi agar setiap password diproses dengan password_hash().</p>
</section>
<section class="panel table-panel">
    <div class="section-title">
        <div><h2>Data akun</h2><p><?= count($users) ?> pengguna terdaftar</p></div>
        <a class="button button-primary" href="<?= e(url('auth/register')) ?>">Tambah pengguna</a>
    </div>
    <?php if ($users === []): ?><p class="empty-state">Belum ada akun terdaftar.</p><?php else: ?>
    <div class="table-scroll"><table><thead><tr><th>Nama</th><th>Email</th><th>Role</th></tr></thead><tbody>
    <?php foreach ($users as $user): ?><tr><td><?= e($user['nama']) ?></td><td><?= e($user['email']) ?></td><td><span class="status-pill"><?= e($user['role']) ?></span></td></tr><?php endforeach; ?>
    </tbody></table></div>
    <?php endif; ?>
</section>
