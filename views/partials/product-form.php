<?php
$gambarTersimpan = urlGambarBarang($product['gambar'] ?? null);
?>
<section class="page-intro">
    <h1><?= h($formTitle) ?></h1>
    <p>Lengkapi informasi barang. Data akan tersimpan pada inventaris RuangStok.</p>
</section>
<section class="panel form-panel">
    <?php if ($errors !== []): ?>
        <div class="notice notice-error"><strong>Data belum bisa disimpan:</strong><ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <form method="post" action="<?= h($formAction) ?>" enctype="multipart/form-data" class="form-grid">
        <?= csrf_field() ?>
        <label class="full-field">Nama Barang<input type="text" name="nama" maxlength="30" value="<?= h($values['nama'] ?? '') ?>" required></label>
        <label>Kategori<select name="kategori" required>
            <option value="">Pilih kategori</option>
            <?php foreach (['Komputer', 'Elektronik', 'Hand Phone'] as $category): ?>
                <option value="<?= h($category) ?>" <?= ($values['kategori'] ?? '') === $category ? 'selected' : '' ?>><?= h($category) ?></option>
            <?php endforeach; ?>
        </select></label>
        <label>Harga Jual<input type="number" name="harga_jual" min="0" max="9999999999" step="1" value="<?= h($values['harga_jual'] ?? '') ?>" required></label>
        <label>Harga Beli<input type="number" name="harga_beli" min="0" max="9999999999" step="1" value="<?= h($values['harga_beli'] ?? '') ?>" required></label>
        <label>Stok<input type="number" name="stok" min="0" max="9999" step="1" value="<?= h($values['stok'] ?? '') ?>" required></label>
        <label class="full-field">Gambar Barang<input type="file" name="gambar" accept="image/jpeg,image/png,image/webp"><small>Opsional. JPG, PNG, atau WebP; maksimal 2 MB.</small></label>
        <?php if ($gambarTersimpan): ?><div class="current-image full-field"><span>Gambar saat ini</span><img src="<?= h($gambarTersimpan) ?>" alt="Gambar <?= h($product['nama'] ?? 'barang') ?>"></div><?php endif; ?>
        <div class="form-actions full-field">
            <a class="button button-outline" href="<?= h(route_url('barang/list')) ?>">Kembali</a>
            <button class="button button-primary" type="submit">Simpan Barang</button>
        </div>
    </form>
</section>
