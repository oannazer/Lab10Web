<?php
$isEdit = $route === 'artikel/ubah';
$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$article = $isEdit && $id ? $db->findArticle((int) $id) : null;
if ($isEdit && !$article) {
    http_response_code(404);
    require __DIR__ . '/../../template/404.php';
    return;
}
$values = $article ?? ['judul' => '', 'kategori' => '', 'status' => 'draft', 'tag' => '', 'isi' => ''];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    foreach (['judul', 'kategori', 'status', 'tag', 'isi'] as $key) {
        $values[$key] = trim((string) ($_POST[$key] ?? ''));
    }
    if ($values['judul'] === '' || strlen($values['judul']) > 150) $errors[] = 'Judul wajib diisi dan maksimal 150 karakter.';
    if ($values['kategori'] === '') $errors[] = 'Pilih kategori artikel.';
    if (!in_array($values['status'], ['draft', 'terbit'], true)) $errors[] = 'Pilih status yang tersedia.';
    if ($values['isi'] === '') $errors[] = 'Isi artikel wajib diisi.';
    if ($errors === []) {
        $db->saveArticle($values, $isEdit ? (int) $id : null);
        flash($isEdit ? 'Artikel berhasil diperbarui.' : 'Artikel berhasil ditambahkan.');
        header('Location: ' . url('artikel/index'));
        exit;
    }
}
$categoryOptions = ['' => 'Pilih kategori'];
foreach ($db->getCategories() as $category) $categoryOptions[$category['nama']] = $category['nama'];
$form = new Form(url($route, $isEdit ? ['id' => (int) $id] : []), $isEdit ? 'Simpan perubahan' : 'Simpan artikel');
$form->setValues($values);
$form->addField('judul', 'Judul', 'text', [], ['required' => true, 'maxlength' => 150]);
$form->addField('kategori', 'Kategori', 'select', $categoryOptions, ['required' => true]);
$form->addField('status', 'Status', 'radio', ['draft' => 'Draft', 'terbit' => 'Terbit'], ['required' => true]);
$form->addField('tag', 'Tag', 'text', [], ['placeholder' => 'PHP, OOP, MySQL']);
$form->addField('isi', 'Isi artikel', 'textarea', [], ['required' => true, 'rows' => 8]);
?>
<section class="page-heading"><h1><?= $isEdit ? 'Ubah artikel' : 'Tambah artikel' ?></h1><p>Validasi server memastikan judul, kategori, status, dan isi terisi. Data yang belum valid tetap muncul di form.</p></section>
<section class="panel form-panel"><?php form_errors($errors); ?><?php $form->displayForm(csrf_token()); ?></section>
