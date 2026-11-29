<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    session_start();
}

$config = require __DIR__ . '/app.php';
require_once __DIR__ . '/../helpers/functions.php';
require_once __DIR__ . '/database.php';
$conn = connect_database($config['database']);
