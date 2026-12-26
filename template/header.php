<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | <?= e($config['name']) ?></title>
    <link rel="stylesheet" href="<?= e(url('assets/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/layout.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/auth.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/api.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/pagination.css')) ?>">
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= e(url('home')) ?>"><span class="brand-mark">11</span><span><strong>Lab10Web</strong><small>OOP, Modular, Autentikasi</small></span></a>
    <nav class="top-nav" aria-label="Navigasi utama">
        <a class="<?= str_starts_with($route, 'oop/') ? 'active' : '' ?>" href="<?= e(url('oop/mobil')) ?>">OOP</a>
        <a class="<?= str_starts_with($route, 'form/') ? 'active' : '' ?>" href="<?= e(url('form/demo')) ?>">Form</a>
        <a class="<?= str_starts_with($route, 'database/') ? 'active' : '' ?>" href="<?= e(url('database/users')) ?>">Database</a>
        <a class="<?= str_starts_with($route, 'barang/') ? 'active' : '' ?>" href="<?= e(url('barang/index')) ?>">Inventaris</a>
        <a class="<?= str_starts_with($route, 'artikel/') && $route !== 'artikel/api-demo' ? 'active' : '' ?>" href="<?= e(url('artikel/index')) ?>">Artikel</a>
        <a class="<?= $route === 'artikel/api-demo' ? 'active' : '' ?>" href="<?= e(url('artikel/api-demo')) ?>">API Artikel</a>
        <a class="<?= str_starts_with($route, 'kategori/') ? 'active' : '' ?>" href="<?= e(url('kategori/index')) ?>">Kategori</a>
        <?php if (Auth::check()): ?>
            <a class="<?= str_starts_with($route, 'dashboard/') ? 'active' : '' ?>" href="<?= e(url('dashboard/index')) ?>">Dashboard</a>
            <a class="<?= str_starts_with($route, 'profile/') ? 'active' : '' ?>" href="<?= e(url('profile/index')) ?>">Profil</a>
            <?php if (Auth::hasRole('admin')): ?><a class="<?= str_starts_with($route, 'admin/') || $route === 'database/users' ? 'active' : '' ?>" href="<?= e(url('admin/index')) ?>">Admin</a><?php endif; ?>
            <form class="nav-logout" method="post" action="<?= e(url('auth/logout')) ?>"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><button type="submit">Logout</button></form>
        <?php else: ?>
            <a class="<?= $route === 'auth/login' ? 'active' : '' ?>" href="<?= e(url('auth/login')) ?>">Login</a>
            <a class="<?= $route === 'auth/register' ? 'active' : '' ?>" href="<?= e(url('auth/register')) ?>">Registrasi</a>
        <?php endif; ?>
    </nav>
</header>
<div class="layout">
    <aside class="sidebar">
        <?php require __DIR__ . '/sidebar.php'; ?>
    </aside>
    <main class="container">
    <?php if ($notice = take_flash()): ?>
        <div class="alert alert-<?= e($notice['type']) ?>" role="status"><?= e($notice['message']) ?></div>
    <?php endif; ?>
