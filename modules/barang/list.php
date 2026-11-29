<?php
$search = trim((string) ($_GET['q'] ?? ''));
$categoryFilter = (string) ($_GET['kategori'] ?? '');
$lowStockFilter = (($_GET['stok'] ?? '') === 'menipis') ? 1 : 0;
$searchPattern = '%' . $search . '%';
$statement = $conn->prepare('SELECT id_barang, kategori, nama, gambar, harga_beli, harga_jual, stok FROM data_barang WHERE nama LIKE ? AND (? = \'\' OR kategori = ?) AND (? = 0 OR stok <= 5) ORDER BY id_barang DESC');
$statement->bind_param('sssi', $searchPattern, $categoryFilter, $categoryFilter, $lowStockFilter);
$statement->execute();
$products = $statement->get_result()->fetch_all(MYSQLI_ASSOC);
$statement->close();
?>
<section class="page-heading page-heading-row">
    <div><h1>Inventaris barang</h1><p>Kelola katalog, pantau jumlah stok, dan perbarui informasi barang.</p></div>
    <a class="button button-primary" href="<?= h(route_url('barang/add')) ?>"><span class="plus-sign">+</span> Tambah barang</a>
</section>
<section class="inventory-summary">
    <div><span class="summary-icon">▤</span><span><strong><?= count($products) ?> barang</strong><small><?= $lowStockFilter ? 'Hasil dengan stok menipis' : 'Sesuai pencarian dan filter saat ini' ?></small></span></div>
    <?php if ($lowStockFilter): ?><a class="text-link" href="<?= h(route_url('barang/list')) ?>">Hapus filter stok <span>×</span></a><?php endif; ?>
</section>
<section class="panel table-panel">
    <form class="table-toolbar" method="get" action="<?= h(route_url('barang/list')) ?>">
        <label class="search-box"><span>⌕</span><input type="search" name="q" value="<?= h($search) ?>" placeholder="Cari nama barang..."><input type="hidden" name="stok" value="<?= $lowStockFilter ? 'menipis' : '' ?>"></label>
        <label class="filter-select"><span>Kategori</span><select name="kategori"><option value="">Semua kategori</option><?php foreach (['Komputer', 'Elektronik', 'Hand Phone'] as $category): ?><option value="<?= h($category) ?>" <?= $categoryFilter === $category ? 'selected' : '' ?>><?= h($category) ?></option><?php endforeach; ?></select></label>
        <button class="button button-outline" type="submit">Terapkan</button>
        <?php if ($search !== '' || $categoryFilter !== '' || $lowStockFilter): ?><a class="clear-filter" href="<?= h(route_url('barang/list')) ?>">Reset</a><?php endif; ?>
    </form>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Barang</th><th>Kategori</th><th>Harga jual</th><th>Harga beli</th><th>Potongan 10%</th><th>Stok tersedia</th><th>Tindakan</th></tr></thead>
            <tbody>
            <?php if ($products === []): ?>
                <tr><td class="empty-state" colspan="7"><span class="empty-icon">⌕</span><strong>Barang tidak ditemukan</strong><small>Coba ubah kata pencarian atau pilih filter yang berbeda.</small></td></tr>
            <?php else: foreach ($products as $product): ?>
                <?php $imageUrl = urlGambarBarang($product['gambar'] ?? null); ?>
                <tr>
                    <td><div class="product-cell"><?php if ($imageUrl): ?><img class="product-thumb" src="<?= h($imageUrl) ?>" alt="<?= h($product['nama']) ?>"><?php else: ?><span class="product-thumb product-initial"><?= h(strtoupper(substr((string) $product['nama'], 0, 1))) ?></span><?php endif; ?><span class="product-title"><strong><?= h($product['nama']) ?></strong><small>ID barang #<?= (int) $product['id_barang'] ?></small></span></div></td>
                    <td><span class="category-pill"><?= h($product['kategori']) ?></span></td>
                    <td class="price-cell"><?= h(formatRupiah($product['harga_jual'])) ?></td>
                    <td class="muted-price"><?= h(formatRupiah($product['harga_beli'])) ?></td>
                    <td class="discount-cell"><?= h(formatRupiah(hitungDiskon((float) $product['harga_jual'], 10))) ?></td>
                    <td><span class="stock-badge <?= (int) $product['stok'] <= 5 ? 'stock-badge-low' : 'stock-badge-good' ?>"><i></i><?= (int) $product['stok'] ?> unit</span></td>
                    <td><div class="table-actions"><a class="icon-action edit-action" aria-label="Ubah <?= h($product['nama']) ?>" title="Ubah" href="<?= h(route_url('barang/edit', ['id' => (int) $product['id_barang']])) ?>">✎</a><a class="icon-action delete-action" aria-label="Hapus <?= h($product['nama']) ?>" title="Hapus" href="<?= h(route_url('barang/delete', ['id' => (int) $product['id_barang']])) ?>">⌫</a></div></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
    <div class="table-footer"><span>Menampilkan <strong><?= count($products) ?></strong> barang</span><span>Nilai potongan adalah simulasi helper 10%</span></div>
</section>
