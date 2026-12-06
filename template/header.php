<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | <?= e($config['name']) ?></title>
    <link rel="stylesheet" href="<?= e(url('assets/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/layout.css')) ?>">
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= e(url('home')) ?>"><span class="brand-mark">10</span><span><strong>Lab10Web</strong><small>PHP OOP dan Framework Modular</small></span></a>
    <nav class="top-nav" aria-label="Navigasi utama">
        <a class="<?= str_starts_with($route, 'oop/') ? 'active' : '' ?>" href="<?= e(url('oop/mobil')) ?>">OOP</a>
        <a class="<?= str_starts_with($route, 'form/') ? 'active' : '' ?>" href="<?= e(url('form/demo')) ?>">Form</a>
        <a class="<?= str_starts_with($route, 'database/') ? 'active' : '' ?>" href="<?= e(url('database/users')) ?>">Database</a>
        <a class="<?= str_starts_with($route, 'barang/') ? 'active' : '' ?>" href="<?= e(url('barang/index')) ?>">Inventaris</a>
        <a class="<?= str_starts_with($route, 'artikel/') ? 'active' : '' ?>" href="<?= e(url('artikel/index')) ?>">Artikel</a>
        <a class="<?= str_starts_with($route, 'kategori/') ? 'active' : '' ?>" href="<?= e(url('kategori/index')) ?>">Kategori</a>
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
