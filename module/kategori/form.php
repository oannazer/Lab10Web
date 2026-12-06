<?php
$isEdit = $route === 'kategori/ubah';
$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$category = $isEdit && $id ? $db->findCategory((int) $id) : null;
if ($isEdit && !$category) {
    http_response_code(404);
    require __DIR__ . '/../../template/404.php';
    return;
}
$name = (string) ($category['nama'] ?? '');
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string) ($_POST['nama'] ?? ''));
    if ($name === '' || strlen($name) > 60) $errors[] = 'Nama kategori wajib diisi dan maksimal 60 karakter.';
    if ($errors === []) {
        try {
            $db->saveCategory($name, $isEdit ? (int) $id : null);
            flash('Kategori berhasil disimpan.');
            header('Location: ' . url('kategori/index'));
            exit;
        } catch (mysqli_sql_exception $exception) {
            $errors[] = 'Nama kategori sudah digunakan.';
        }
    }
}
$form = new Form(url($route, $isEdit ? ['id' => (int) $id] : []), 'Simpan kategori');
$form->setValues(['nama' => $name]);
$form->addField('nama', 'Nama kategori', 'text', [], ['required' => true, 'maxlength' => 60]);
?>
<section class="page-heading"><h1><?= $isEdit ? 'Ubah kategori' : 'Tambah kategori' ?></h1><p>Contoh pengembangan modul kategori sesuai tantangan mandiri.</p></section>
<section class="panel form-panel"><?php form_errors($errors); ?><?php $form->displayForm(csrf_token()); ?></section>
