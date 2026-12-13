<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    echo '<section class="panel narrow"><h1>Metode tidak diizinkan</h1><p>Gunakan tombol logout pada navigasi.</p></section>';
    return;
}
verify_csrf();
Auth::logout();
header('Location: ' . url('auth/login'));
exit;
