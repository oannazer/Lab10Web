<?php
$errors = [];
$submitted = [];
$values = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $values = $_POST;
    foreach (['nama', 'password', 'tanggal_lahir', 'jenis_kelamin', 'agama', 'alamat'] as $required) {
        if (trim((string) ($_POST[$required] ?? '')) === '') {
            $errors[] = 'Field ' . str_replace('_', ' ', $required) . ' wajib diisi.';
        }
    }
    if (!filter_var((string) ($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Alamat email belum valid.';
    }
    if (!isset($_POST['hobi']) || !is_array($_POST['hobi'])) {
        $errors[] = 'Pilih setidaknya satu hobi.';
    }
    if ($errors === []) {
        $submitted = [
            'Nama' => (string) $_POST['nama'],
            'Email' => (string) $_POST['email'],
            'Tanggal lahir' => (string) $_POST['tanggal_lahir'],
            'Jenis kelamin' => (string) $_POST['jenis_kelamin'],
            'Agama' => (string) $_POST['agama'],
            'Hobi' => implode(', ', array_map('strval', (array) $_POST['hobi'])),
            'Alamat' => (string) $_POST['alamat'],
        ];
    }
}
$form = new Form(url('form/demo'), 'Tampilkan Data Form');
$form->setValues($values);
$form->addField('nama', 'Nama Lengkap', 'text', [], ['required' => true, 'maxlength' => 100, 'placeholder' => 'Masukkan nama']);
$form->addField('email', 'Email', 'text', [], ['required' => true, 'placeholder' => 'nama@example.com']);
$form->addField('password', 'Password', 'password', [], ['required' => true, 'autocomplete' => 'new-password']);
$form->addField('tanggal_lahir', 'Tanggal Lahir', 'date', [], ['required' => true]);
$form->addField('jenis_kelamin', 'Jenis Kelamin', 'radio', ['L' => 'Laki-laki', 'P' => 'Perempuan'], ['required' => true]);
$form->addField('agama', 'Agama', 'select', ['' => 'Pilih agama', 'Islam' => 'Islam', 'Kristen' => 'Kristen', 'Katolik' => 'Katolik', 'Hindu' => 'Hindu', 'Buddha' => 'Buddha'], ['required' => true, 'default' => 'Islam']);
$form->addField('hobi', 'Hobi', 'checkbox', ['Membaca' => 'Membaca', 'Coding' => 'Coding', 'Traveling' => 'Traveling']);
$form->addField('alamat', 'Alamat Lengkap', 'textarea', [], ['required' => true, 'rows' => 4, 'default' => 'Alamat belum diisi']);
?>
<section class="page-heading"><h1>Form dinamis</h1><p>Class Form menghasilkan beragam jenis field. Form POST divalidasi di server dan hasilnya ditampilkan kembali dengan escaping HTML.</p></section>
<section class="panel form-panel">
    <?php form_errors($errors); ?>
    <?php if ($submitted !== []): ?>
        <div class="alert alert-success">Data formulir diterima. Kata sandi tidak ditampilkan.</div>
        <dl class="result-list"><?php foreach ($submitted as $label => $value): ?><dt><?= e($label) ?></dt><dd><?= nl2br(e($value)) ?></dd><?php endforeach; ?></dl>
    <?php endif; ?>
    <?php $form->displayForm(csrf_token()); ?>
</section>
