<?php
declare(strict_types=1);

require_once __DIR__ . '/config/bootstrap.php';

$routes = [
    'home' => __DIR__ . '/views/home.php',
    'profil' => __DIR__ . '/views/profil.php',
    'kontak' => __DIR__ . '/views/kontak.php',
    'functions' => __DIR__ . '/views/functions-demo.php',
    'latihan/include' => __DIR__ . '/modules/latihan/include-demo.php',
    'latihan/require' => __DIR__ . '/modules/latihan/require-demo.php',
    'barang/list' => __DIR__ . '/modules/barang/list.php',
    'barang/add' => __DIR__ . '/modules/barang/add.php',
    'barang/edit' => __DIR__ . '/modules/barang/edit.php',
    'barang/delete' => __DIR__ . '/modules/barang/delete.php',
    'auth/login' => __DIR__ . '/modules/auth/login.php',
    'auth/logout' => null,
];

$requestedPage = $_GET['page'] ?? 'home';
$page = is_string($requestedPage) ? trim($requestedPage, '/') : '';
$notFound = !array_key_exists($page, $routes);
if ($notFound) {
    http_response_code(404);
    $page = '404';
    $contentFile = __DIR__ . '/views/404.php';
} else {
    $contentFile = $routes[$page];
}

if (!$notFound && $page === 'auth/logout') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Metode permintaan tidak diizinkan.');
    }
    verify_csrf();
    unset($_SESSION['user']);
    session_regenerate_id(true);
    flash_set('success', 'Anda sudah keluar dari aplikasi.');
    redirect_to('home');
}

$protectedRoutes = ['barang/list', 'barang/add', 'barang/edit', 'barang/delete'];
if (!$notFound && in_array($page, $protectedRoutes, true)) {
    require_login();
}

$pageTitle = $notFound ? 'Halaman tidak ditemukan' : match ($page) {
    'home' => 'Home',
    'profil' => 'Profil',
    'kontak' => 'Kontak',
    'functions' => 'Library Function',
    'latihan/include' => 'Praktik Include',
    'latihan/require' => 'Praktik Require',
    'barang/list' => 'Data Barang',
    'barang/add' => 'Tambah Barang',
    'barang/edit' => 'Ubah Barang',
    'barang/delete' => 'Hapus Barang',
    'auth/login' => 'Login',
    default => 'PHP Modular',
};
$activeRoute = $page;

require __DIR__ . '/views/header.php';
require $contentFile;
require __DIR__ . '/views/footer.php';
