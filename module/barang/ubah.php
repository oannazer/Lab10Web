<?php
$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$product = $id ? $db->findProduct((int) $id) : null;
if (!$product) {
    http_response_code(404);
    require __DIR__ . '/../../template/404.php';
    return;
}
$errors = [];
$values = $product;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $values = array_merge($product, array_map(static fn($v) => is_scalar($v) ? trim((string) $v) : '', $_POST));
    $errors = validasi_barang($values);
    if ($errors === []) {
        $db->saveProduct($values, (int) $id);
        flash('Data barang berhasil diperbarui.');
        header('Location: ' . url('barang/index'));
        exit;
    }
}
render_product_form($values, $errors, 'Ubah barang');
