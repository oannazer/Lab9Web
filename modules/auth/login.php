<?php
$errors = [];
$username = '';
if (is_logged_in()) {
    redirect_to('barang/list');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if (hash_equals((string) $config['demo_user'], $username) && hash_equals((string) $config['demo_password'], $password)) {
        session_regenerate_id(true);
        $_SESSION['user'] = $username;
        flash_set('success', 'Login berhasil. Modul CRUD barang sekarang bisa dibuka.');
        redirect_to('barang/list');
    }
    $errors[] = 'Nama pengguna atau kata sandi tidak sesuai.';
}
?>
<section class="login-layout">
    <div class="login-message"><div class="login-brand"><span class="brand-mark"><i></i><i></i><i></i><i></i></span> RuangStok</div><h1>Semua stok dalam satu pandangan.</h1><p>Masuk ke ruang kerja inventaris untuk mengelola barang dan memantau persediaan.</p><div class="login-points"><span>✓ Data barang tersimpan terpusat</span><span>✓ Akses pengelolaan terlindungi</span></div></div>
    <section class="panel login-card"><h2>Selamat datang kembali</h2><p class="section-copy">Masuk menggunakan akun admin praktikum.</p>
        <?php if ($errors !== []): ?><div class="notice notice-error"><ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        <form method="post" action="<?= h(route_url('auth/login')) ?>" class="form-grid single-column">
            <?= csrf_field() ?>
            <label>Nama pengguna<input type="text" name="username" autocomplete="username" value="<?= h($username) ?>" required></label>
            <label>Kata sandi<input type="password" name="password" autocomplete="current-password" required></label>
            <div class="form-actions"><button class="button button-primary login-submit" type="submit">Masuk ke akun <span>→</span></button></div>
        </form>
        <a class="login-back" href="<?= h(route_url('home')) ?>">Kembali ke dashboard</a>
    </section>
</section>
