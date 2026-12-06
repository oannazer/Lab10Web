<?php
$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo '<section class="panel narrow"><h1>Metode tidak diizinkan</h1><a class="button" href="' . e(url('kategori/index')) . '">Kembali</a></section>';
    return;
}
verify_csrf();
$deleted = $id ? $db->deleteCategory((int) $id) : false;
flash($deleted ? 'Kategori berhasil dihapus.' : 'Kategori tidak ditemukan.', $deleted ? 'success' : 'error');
header('Location: ' . url('kategori/index'));
exit;
