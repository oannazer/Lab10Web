<?php
declare(strict_types=1);

require_once __DIR__ . '/../class/Database.php';

$config = require __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

function listResponse(int $status, array $payload): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    header('Allow: GET');
    listResponse(405, ['success' => false, 'message' => 'Endpoint hanya menerima GET.']);
}

$rawKeyword = $_GET['q'] ?? '';
if (!is_string($rawKeyword)) {
    listResponse(400, ['success' => false, 'message' => 'Kata kunci tidak valid.']);
}
$keyword = trim($rawKeyword);
$rawPage = $_GET['page'] ?? '1';
$rawPerPage = $_GET['per_page'] ?? '10';

if (mb_strlen($keyword) > 100) {
    listResponse(400, ['success' => false, 'message' => 'Kata kunci maksimal 100 karakter.']);
}
if (!is_string($rawPage) || filter_var($rawPage, FILTER_VALIDATE_INT) === false || (int) $rawPage < 1) {
    listResponse(400, ['success' => false, 'message' => 'Nomor halaman harus berupa bilangan positif.']);
}
if (!is_string($rawPerPage) || !in_array($rawPerPage, ['5', '10', '20'], true)) {
    listResponse(400, ['success' => false, 'message' => 'Jumlah data per halaman tidak valid.']);
}

try {
    $db = new Database($config['database']);
    $result = $db->searchArticles($keyword, (int) $rawPage, (int) $rawPerPage);
    listResponse(200, ['success' => true, ...$result]);
} catch (Throwable $exception) {
    error_log('Artikel pagination API: ' . $exception->getMessage());
    listResponse(500, ['success' => false, 'message' => 'Terjadi kesalahan saat mengambil data artikel.']);
}
