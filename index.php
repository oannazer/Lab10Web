<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Mobil.php';
require_once __DIR__ . '/class/Mahasiswa.php';
require_once __DIR__ . '/class/Produk.php';
require_once __DIR__ . '/module/barang/form-helper.php';

$config = require __DIR__ . '/config.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$basePath = rtrim($config['base_path'], '/');
$pathInfo = (string) ($_SERVER['PATH_INFO'] ?? '');
if ($pathInfo !== '') {
    $route = trim($pathInfo, '/');
} else {
    $requestPath = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';
    if (str_starts_with($requestPath, $basePath)) {
        $requestPath = substr($requestPath, strlen($basePath));
    }
    $route = trim($requestPath, '/');
}
$route = $route === '' ? 'home' : $route;

$routes = [
    'home' => ['module/home.php', 'Dashboard', 'app'],
    'oop/mobil' => ['module/oop/mobil.php', 'Class Mobil', null],
    'oop/mahasiswa' => ['module/oop/mahasiswa.php', 'Latihan Mahasiswa', null],
    'oop/produk' => ['module/oop/produk.php', 'Latihan Produk', null],
    'form/demo' => ['module/form/demo.php', 'Form Dinamis', null],
    'database/users' => ['module/user/index.php', 'Pengelolaan User OOP', 'users'],
    'barang/index' => ['module/barang/index.php', 'Data Barang', 'app'],
    'barang/tambah' => ['module/barang/tambah.php', 'Tambah Barang', 'app'],
    'barang/ubah' => ['module/barang/ubah.php', 'Ubah Barang', 'app'],
    'barang/hapus' => ['module/barang/hapus.php', 'Hapus Barang', 'app'],
    'artikel/index' => ['module/artikel/index.php', 'Daftar Artikel', 'app'],
    'artikel/tambah' => ['module/artikel/form.php', 'Tambah Artikel', 'app'],
    'artikel/ubah' => ['module/artikel/form.php', 'Ubah Artikel', 'app'],
    'artikel/hapus' => ['module/artikel/hapus.php', 'Hapus Artikel', 'app'],
    'kategori/index' => ['module/kategori/index.php', 'Daftar Kategori', 'app'],
    'kategori/tambah' => ['module/kategori/form.php', 'Tambah Kategori', 'app'],
    'kategori/ubah' => ['module/kategori/form.php', 'Ubah Kategori', 'app'],
    'kategori/hapus' => ['module/kategori/hapus.php', 'Hapus Kategori', 'app'],
];

$notFound = !isset($routes[$route]);
$pageTitle = $notFound ? 'Halaman Tidak Ditemukan' : $routes[$route][1];
$databaseProfile = $notFound ? null : $routes[$route][2];
$db = null;
$databaseError = '';
if ($databaseProfile !== null) {
    try {
        $settings = $databaseProfile === 'users' ? $config['users_database'] : $config['database'];
        $db = new Database($settings);
    } catch (RuntimeException $exception) {
        $databaseError = $exception->getMessage();
    }
}

ob_start();
if ($notFound) {
    http_response_code(404);
    require __DIR__ . '/template/404.php';
} elseif ($databaseError !== '') {
    http_response_code(503);
    echo '<section class="panel narrow"><h1>Koneksi belum tersedia</h1><p>' . e($databaseError) . '</p><p>Jalankan XAMPP MySQL lalu impor file <code>database.sql</code> melalui phpMyAdmin.</p></section>';
} else {
    require __DIR__ . '/' . $routes[$route][0];
}
$pageContent = ob_get_clean();
require __DIR__ . '/template/header.php';
echo $pageContent;
require __DIR__ . '/template/footer.php';
