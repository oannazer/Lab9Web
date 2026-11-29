<?php
$errors = [];
$nama = '';
$email = '';
$pesanKontak = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $nama = trim((string) ($_POST['nama'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $pesanKontak = trim((string) ($_POST['pesan'] ?? ''));
    if ($nama === '' || strlen($nama) > 60) {
        $errors[] = 'Nama wajib diisi dan maksimal 60 karakter.';
    }
    if (!validasiEmail($email)) {
        $errors[] = 'Masukkan alamat email dengan format yang benar.';
    }
    if ($pesanKontak === '' || strlen($pesanKontak) > 500) {
        $errors[] = 'Pesan wajib diisi dan maksimal 500 karakter.';
    }
    if ($errors === []) {
        flash_set('success', 'Contoh formulir kontak berhasil divalidasi. Pesan tidak dikirim ke server email.');
        redirect_to('kontak');
    }
}
?>
<section class="page-heading">
    <div><h1>Hubungi kami</h1><p>Punya pertanyaan seputar pencatatan barang? Kirim pesan melalui formulir ini.</p></div>
    <span class="heading-decoration" aria-hidden="true">✉</span>
</section>
<section class="contact-layout">
    <aside class="panel contact-card">
        <div class="contact-symbol">✉</div><h2>RuangStok Support</h2>
        <p>Formulir ini mempraktikkan pemeriksaan format email dengan helper <code>validasiEmail()</code>. Pesan ditampilkan sebagai hasil validasi dan tidak dikirim ke email.</p>
        <div class="contact-detail"><span>Jam layanan</span><strong>Senin - Jumat, 08.00 - 16.00</strong></div>
        <div class="contact-detail"><span>Topik bantuan</span><strong>Data barang dan persediaan</strong></div>
    </aside>
    <section class="panel form-panel contact-form-panel">
        <h2>Kirim pesan</h2><p class="section-copy">Lengkapi informasi berikut dan periksa hasil validasinya.</p>
        <?php if ($errors !== []): ?>
            <div class="notice notice-error"><strong>Periksa kembali isian:</strong><ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div>
        <?php endif; ?>
        <form method="post" action="<?= h(route_url('kontak')) ?>" class="form-grid">
            <?= csrf_field() ?>
            <label class="full-field">Nama<input type="text" name="nama" maxlength="60" value="<?= h($nama) ?>" required></label>
            <label class="full-field">Email<input type="email" name="email" value="<?= h($email) ?>" required></label>
            <label class="full-field">Pesan<textarea name="pesan" rows="5" maxlength="500" required><?= h($pesanKontak) ?></textarea><small><?= h(ringkasTeks($pesanKontak, 100)) ?></small></label>
            <div class="form-actions full-field"><button class="button button-primary" type="submit">Kirim pesan</button></div>
        </form>
    </section>
</section>
