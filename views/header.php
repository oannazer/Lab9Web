<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle ?? $config['name']) ?> | <?= h($config['name']) ?></title>
    <link rel="stylesheet" href="<?= h(asset_url('assets/css/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="<?= h(route_url('home')) ?>" aria-label="RuangStok, ke dashboard">
            <span class="brand-mark" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
            <span><strong>Ruang<span>Stok</span></strong><small>Kelola inventaris dengan mudah</small></span>
        </a>
        <nav class="main-nav" aria-label="Navigasi utama">
            <a class="<?= $activeRoute === 'home' ? 'active' : '' ?>" href="<?= h(route_url('home')) ?>"><span class="nav-icon">⌂</span>Dashboard</a>
            <a class="<?= str_starts_with($activeRoute, 'barang/') ? 'active' : '' ?>" href="<?= h(route_url('barang/list')) ?>"><span class="nav-icon">▤</span>Barang</a>
            <a class="<?= $activeRoute === 'functions' ? 'active' : '' ?>" href="<?= h(route_url('functions')) ?>"><span class="nav-icon">⌘</span>Utilitas</a>
            <a class="<?= $activeRoute === 'profil' ? 'active' : '' ?>" href="<?= h(route_url('profil')) ?>"><span class="nav-icon">◉</span>Tentang</a>
            <a class="<?= $activeRoute === 'kontak' ? 'active' : '' ?>" href="<?= h(route_url('kontak')) ?>"><span class="nav-icon">✉</span>Kontak</a>
        </nav>
        <div class="header-account">
            <?php if (is_logged_in()): ?>
                <span class="account-avatar"><?= h(strtoupper(substr((string) $_SESSION['user'], 0, 1))) ?></span>
                <span class="account-name"><?= h($_SESSION['user']) ?></span>
                <form class="nav-logout" method="post" action="<?= h(route_url('auth/logout')) ?>">
                    <?= csrf_field() ?>
                    <button class="button button-quiet" type="submit">Keluar</button>
                </form>
            <?php else: ?>
                <a class="button button-login" href="<?= h(route_url('auth/login')) ?>"><span>Masuk</span><b>→</b></a>
            <?php endif; ?>
        </div>
    </div>
</header>
<div class="app-shell">
    <main class="main-content">
        <?php if ($flash = flash_take()): ?>
            <div class="notice notice-<?= h($flash['type']) ?>" role="status"><span class="notice-mark"><?= $flash['type'] === 'success' ? '✓' : '!' ?></span><?= h($flash['message']) ?></div>
        <?php endif; ?>
