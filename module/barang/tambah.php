<?php
$errors = [];
$values = ['kategori' => '', 'nama' => '', 'harga_beli' => '', 'harga_jual' => '', 'stok' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $values = array_map(static fn($v) => is_scalar($v) ? trim((string) $v) : '', $_POST);
    $errors = validasi_barang($values);
    if ($errors === []) {
        $db->saveProduct($values);
        flash('Barang berhasil ditambahkan.');
        header('Location: ' . url('barang/index'));
        exit;
    }
}
render_product_form($values, $errors, 'Tambah barang');
