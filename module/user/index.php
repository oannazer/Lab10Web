<?php
$errors = [];
$values = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (isset($_POST['delete_id'])) {
        $deleteId = filter_var($_POST['delete_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($deleteId && $db->deleteUser((int) $deleteId)) {
            flash('Data user berhasil dihapus.');
        } else {
            flash('Data user tidak ditemukan.', 'error');
        }
        header('Location: ' . url('database/users'));
        exit;
    }
    $values = $_POST;
    $nama = trim((string) ($_POST['nama'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    if ($nama === '' || strlen($nama) > 100) {
        $errors[] = 'Nama wajib diisi dan maksimal 100 karakter.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Masukkan alamat email yang valid.';
    }
    if ($errors === []) {
        try {
            $db->insertUser($nama, $email);
            flash('Data user berhasil disimpan.');
            header('Location: ' . url('database/users'));
            exit;
        } catch (mysqli_sql_exception $exception) {
            $errors[] = $exception->getCode() === 1062 ? 'Email tersebut sudah terdaftar.' : 'Data user gagal disimpan.';
        }
    }
}
$users = $db->getAllUsers();
$form = new Form(url('database/users'), 'Simpan Pengguna');
$form->setValues($values);
$form->addField('nama', 'Nama Lengkap', 'text', [], ['required' => true, 'maxlength' => 100]);
$form->addField('email', 'Email', 'text', [], ['required' => true, 'maxlength' => 120, 'placeholder' => 'nama@example.com']);
?>
<section class="page-heading"><h1>Class Database untuk User</h1><p>Class Database membuka koneksi ke database latihan_oop dan menjalankan operasi baca, insert, serta delete dengan prepared statement.</p></section>
<div class="two-column">
    <section class="panel form-panel"><h2>Tambah pengguna</h2><?php form_errors($errors); ?><?php $form->displayForm(csrf_token()); ?></section>
    <section class="panel table-panel"><div class="section-title"><div><h2>Data pengguna</h2><p><?= count($users) ?> pengguna tersimpan</p></div></div>
        <?php if ($users === []): ?><p class="empty-state">Belum ada data user. Tambahkan melalui form.</p><?php else: ?>
        <div class="table-scroll"><table><thead><tr><th>Nama</th><th>Email</th><th>Aksi</th></tr></thead><tbody>
        <?php foreach ($users as $user): ?><tr><td><?= e($user['nama']) ?></td><td><?= e($user['email']) ?></td><td><form method="post" action="<?= e(url('database/users')) ?>" onsubmit="return confirm('Hapus data user ini?')"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="delete_id" value="<?= (int) $user['id'] ?>"><button class="button button-danger button-small" type="submit">Hapus</button></form></td></tr><?php endforeach; ?>
        </tbody></table></div><?php endif; ?>
    </section>
</div>
