<?php
if (Auth::check()) {
    header('Location: ' . url('dashboard/index'));
    exit;
}
$email = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    try {
        $user = filter_var($email, FILTER_VALIDATE_EMAIL) ? $db->findUserByEmail($email) : null;
        if ($user && password_verify($password, (string) $user['password_hash'])) {
            session_regenerate_id(true);
            unset($_SESSION['_csrf']);
            $_SESSION['user'] = [
                'id' => (int) $user['id'],
                'nama' => (string) $user['nama'],
                'email' => (string) $user['email'],
                'role' => (string) $user['role'],
            ];
            flash('Login berhasil. Selamat datang, ' . $user['nama'] . '.');
            header('Location: ' . url('dashboard/index'));
            exit;
        }
        $error = 'Email atau password tidak sesuai.';
    } catch (Throwable $exception) {
        error_log($exception->getMessage());
        $error = 'Login belum dapat diproses. Periksa koneksi database dan coba lagi.';
    }
}
?>
<section class="page-heading">
    <h1>Login</h1>
    <p>Masuk untuk membuka dashboard dan fitur yang memerlukan autentikasi.</p>
</section>
<section class="panel form-panel auth-panel">
    <h2>Masuk ke Lab10Web</h2>
    <?php if ($error !== ''): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post" action="<?= e(url('auth/login')) ?>" class="form-grid">
        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
        <fieldset class="form-field"><legend>Email</legend><input type="email" name="email" autocomplete="username" value="<?= e($email) ?>" required autofocus></fieldset>
        <fieldset class="form-field"><legend>Password</legend><input type="password" name="password" autocomplete="current-password" required></fieldset>
        <div class="form-actions"><button class="button button-primary" type="submit">Login</button></div>
    </form>
    <p class="auth-switch">Belum punya akun? <a href="<?= e(url('auth/register')) ?>">Daftar sekarang</a></p>
</section>
