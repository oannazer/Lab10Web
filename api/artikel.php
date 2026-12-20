<?php
declare(strict_types=1);

require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';
$config = require __DIR__ . '/../config.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

function respond(int $status, array $body): never
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function apiError(int $status, string $message): never
{
    respond($status, ['success' => false, 'message' => $message]);
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$allowed = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];
if (!in_array($method, $allowed, true)) {
    header('Allow: ' . implode(', ', $allowed));
    apiError(405, 'Method tidak diizinkan.');
}

if ($method !== 'GET') {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => rtrim($config['base_path'], '/') . '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
    if (!Auth::check()) {
        apiError(401, 'Silakan login terlebih dahulu.');
    }
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!is_string($token) || !isset($_SESSION['_csrf']) || !hash_equals((string) $_SESSION['_csrf'], $token)) {
        apiError(403, 'Token keamanan tidak valid. Muat ulang halaman.');
    }
    session_write_close();
}

$id = null;
if (isset($_GET['id'])) {
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        apiError(400, 'ID tidak valid.');
    }
}
if (in_array($method, ['PUT', 'PATCH', 'DELETE'], true) && $id === null) {
    apiError(400, 'ID wajib diisi.');
}
if ($method === 'POST' && $id !== null) {
    apiError(400, 'POST tidak menerima ID.');
}

try {
    if (in_array($method, ['POST', 'PUT', 'PATCH'], true)) {
        $contentType = strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0]));
        if ($contentType !== 'application/json') {
            apiError(415, 'Gunakan Content-Type application/json.');
        }
        $raw = file_get_contents('php://input', false, null, 0, 65537);
        if ($raw === false || strlen($raw) > 65536) {
            apiError(400, 'Isi request terlalu besar atau tidak dapat dibaca.');
        }
        $input = json_decode($raw, true);
        if (!is_array($input) || array_is_list($input) || json_last_error() !== JSON_ERROR_NONE) {
            apiError(400, 'Body harus berupa objek JSON yang valid.');
        }
    }

    $db = new Database($config['database']);
    if ($method === 'GET') {
        if ($id === null) {
            respond(200, ['success' => true, 'data' => $db->getArticles(), 'categories' => array_column($db->getCategories(), 'nama')]);
        }
        $article = $db->findArticle($id);
        if (!$article) apiError(404, 'Artikel tidak ditemukan.');
        respond(200, ['success' => true, 'data' => $article]);
    }

    $existing = $id !== null ? $db->findArticle($id) : null;
    if ($id !== null && !$existing) apiError(404, 'Artikel tidak ditemukan.');
    if ($method === 'DELETE') {
        if (!$db->deleteArticle($id)) apiError(404, 'Artikel tidak ditemukan.');
        respond(200, ['success' => true, 'message' => 'Artikel berhasil dihapus.']);
    }

    $fields = ['judul', 'kategori', 'status', 'tag', 'isi'];
    if (array_diff(array_keys($input), $fields)) apiError(400, 'Ada field yang tidak dikenal.');
    if ($method === 'PATCH' && $input === []) apiError(400, 'Isi perubahan wajib dikirim.');
    $data = $method === 'PATCH' ? array_intersect_key($existing, array_flip($fields)) : [
        'judul' => '', 'kategori' => '', 'status' => 'draft', 'tag' => '', 'isi' => '',
    ];
    foreach ($input as $key => $value) {
        if (!is_string($value)) apiError(400, 'Semua field harus berupa teks.');
        $data[$key] = trim($value);
    }
    if ($data['judul'] === '' || mb_strlen($data['judul']) > 150 || $data['isi'] === '') {
        apiError(400, 'Judul dan isi wajib diisi. Judul maksimal 150 karakter.');
    }
    if (mb_strlen($data['tag']) > 200 || !in_array($data['status'], ['draft', 'terbit'], true)) {
        apiError(400, 'Status atau tag tidak valid.');
    }
    $categories = array_column($db->getCategories(), 'nama');
    if (!in_array($data['kategori'], $categories, true)) apiError(400, 'Pilih kategori yang tersedia.');
    if ($method === 'POST') {
        $newId = $db->createArticle($data);
        respond(201, ['success' => true, 'message' => 'Artikel berhasil ditambahkan.', 'id' => $newId]);
    }
    $db->saveArticle($data, $id);
    respond(200, ['success' => true, 'message' => 'Artikel berhasil diperbarui.', 'id' => $id]);
} catch (Throwable $exception) {
    error_log('Artikel API: ' . $exception->getMessage());
    apiError(500, 'Terjadi kesalahan pada server.');
}
