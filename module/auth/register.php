<?php
if (Auth::check()) {
    header('Location: ' . url('dashboard/index'));
    exit;
}
$values = ['nama' => '', 'email' => ''];
$errors = [];
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $values['nama'] = trim((string) ($_POST['nama'] ?? ''));
    $values['email'] = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $confirmation = (string) ($_POST['konfirmasi'] ?? '');
    if ($values['nama'] === '' || mb_strlen($values['nama']) > 100) {
        $errors[] = 'Nama wajib diisi dan maksimal 100 karakter.';
    }
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL) || strlen($values['email']) > 120) {
        $errors[] = 'Masukkan alamat email yang valid.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password minimal 8 karakter.';
    }
    if ($password !== $confirmation) {
        $errors[] = 'Konfirmasi password tidak sama.';
    }
    if ($errors === []) {
        try {
            if ($db->findUserByEmail($values['email'])) {
                $errors[] = 'Email sudah terdaftar. Gunakan email lain atau login.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $db->registerUser($values['nama'], $values['email'], $hash);
                $success = 'Registrasi berhasil. Silakan login menggunakan akun Anda.';
                $values = ['nama' => '', 'email' => ''];
            }
        } catch (mysqli_sql_exception $exception) {
            if ((int) $exception->getCode() === 1062) {
                $errors[] = 'Email sudah terdaftar. Gunakan email lain atau login.';
            } else {
                error_log($exception->getMessage());
                $errors[] = 'Registrasi belum dapat diproses. Silakan coba lagi.';
            }
        }
    }
}
?>
<section class="page-heading">
    <h1>Buat akun</h1>
    <p>Daftarkan akun pengguna. Setiap akun baru mendapat role user.</p>
</section>
<section class="panel form-panel auth-panel">
    <h2>Registrasi pengguna</h2>
    <?php if ($success !== ''): ?><div class="alert alert-success" role="status"><?= e($success) ?></div><?php endif; ?>
    <?php form_errors($errors); ?>
    <form method="post" action="<?= e(url('auth/register')) ?>" class="form-grid">
        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
        <fieldset class="form-field"><legend>Nama lengkap</legend><input name="nama" maxlength="100" autocomplete="name" value="<?= e($values['nama']) ?>" required></fieldset>
        <fieldset class="form-field"><legend>Email</legend><input type="email" name="email" maxlength="120" autocomplete="email" value="<?= e($values['email']) ?>" required></fieldset>
        <fieldset class="form-field"><legend>Password</legend><input type="password" name="password" minlength="8" autocomplete="new-password" required></fieldset>
        <fieldset class="form-field"><legend>Konfirmasi password</legend><input type="password" name="konfirmasi" minlength="8" autocomplete="new-password" required></fieldset>
        <div class="form-actions"><button class="button button-primary" type="submit">Daftar</button></div>
    </form>
    <p class="auth-switch">Sudah punya akun? <a href="<?= e(url('auth/login')) ?>">Login di sini</a></p>
</section>
