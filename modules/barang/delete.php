<?php
$id = filter_var($_GET['id'] ?? $_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id || !($product = cariBarang($conn, (int) $id))) {
    http_response_code(404);
    require __DIR__ . '/../../views/404.php';
    return;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $postedId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if (!$postedId || (int) $postedId !== (int) $id) {
        http_response_code(400);
        exit('ID barang tidak cocok.');
    }
    try {
        $statement = $conn->prepare('DELETE FROM data_barang WHERE id_barang = ?');
        $statement->bind_param('i', $id);
        $statement->execute();
        $deleted = $statement->affected_rows > 0;
        $statement->close();
        if ($deleted) {
            hapusGambarBarang((string) $product['gambar']);
            flash_set('success', 'Barang berhasil dihapus.');
        } else {
            flash_set('error', 'Data barang sudah tidak tersedia.');
        }
        redirect_to('barang/list');
    } catch (Throwable $exception) {
        error_log('Delete product error: ' . $exception->getMessage());
        flash_set('error', 'Barang belum dapat dihapus. Coba lagi.');
        redirect_to('barang/list');
    }
}
$imageUrl = urlGambarBarang($product['gambar'] ?? null);
?>
<section class="page-intro"><h1>Hapus barang</h1><p>Periksa barang ini sebelum mengonfirmasi penghapusan dari inventaris.</p></section>
<section class="panel confirm-panel">
    <div class="confirm-product">
        <?php if ($imageUrl): ?><img class="product-thumb large-thumb" src="<?= h($imageUrl) ?>" alt="<?= h($product['nama']) ?>"><?php endif; ?>
        <div><p class="record-id">ID Barang <?= (int) $product['id_barang'] ?></p><h2><?= h($product['nama']) ?></h2><p><?= h($product['kategori']) ?> · Stok <?= (int) $product['stok'] ?></p><p>Harga jual: <strong><?= h(formatRupiah($product['harga_jual'])) ?></strong></p></div>
    </div>
    <form method="post" action="<?= h(route_url('barang/delete', ['id' => (int) $id])) ?>" class="form-actions">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $id ?>">
        <a class="button button-outline" href="<?= h(route_url('barang/list')) ?>">Batal</a>
        <button class="button button-danger-solid" type="submit">Ya, Hapus Barang</button>
    </form>
</section>
