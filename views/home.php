<?php
$summary = $conn->query('SELECT COUNT(*) AS jumlah, COALESCE(SUM(stok), 0) AS total_stok, COALESCE(SUM(harga_beli * stok), 0) AS nilai_persediaan, COALESCE(SUM(CASE WHEN stok <= 5 THEN 1 ELSE 0 END), 0) AS stok_menipis FROM data_barang')->fetch_assoc();
$recent = $conn->query('SELECT id_barang, nama, kategori, harga_jual, stok FROM data_barang ORDER BY id_barang DESC LIMIT 5')->fetch_all(MYSQLI_ASSOC);
$lowStock = $conn->query('SELECT id_barang, nama, kategori, stok FROM data_barang WHERE stok <= 5 ORDER BY stok ASC, nama ASC LIMIT 5')->fetch_all(MYSQLI_ASSOC);
$ringkasan = ringkasTeks('Semua data persediaan, harga, dan stok dalam satu tempat. Pantau barang dan lakukan pembaruan dengan cepat.', 115);
?>
<section class="dashboard-top">
    <div class="dashboard-heading">
        <p class="date-line"><?= h(date('d/m/Y')) ?> <span class="date-dot"></span> Sistem inventaris</p>
        <h1>Selamat datang di RuangStok</h1>
        <p><?= h($ringkasan) ?></p>
    </div>
    <div class="dashboard-actions">
        <a class="button button-outline" href="<?= h(route_url('barang/list')) ?>">Lihat inventaris</a>
        <a class="button button-primary" href="<?= h(route_url(is_logged_in() ? 'barang/add' : 'auth/login')) ?>"><span class="plus-sign">+</span> Tambah barang</a>
    </div>
</section>

<section class="metric-grid" aria-label="Ringkasan inventaris">
    <article class="metric-card"><div class="metric-top"><span class="metric-icon icon-blue">▤</span><span class="metric-trend">Katalog</span></div><span class="metric-label">Jenis barang</span><strong class="metric-value"><?= (int) $summary['jumlah'] ?></strong><span class="metric-foot">SKU tercatat di sistem</span></article>
    <article class="metric-card"><div class="metric-top"><span class="metric-icon icon-violet">▦</span><span class="metric-trend">Persediaan</span></div><span class="metric-label">Total unit stok</span><strong class="metric-value"><?= number_format((int) $summary['total_stok'], 0, ',', '.') ?></strong><span class="metric-foot">Unit dari seluruh barang</span></article>
    <article class="metric-card"><div class="metric-top"><span class="metric-icon icon-amber">!</span><span class="metric-trend trend-warning">Perlu perhatian</span></div><span class="metric-label">Stok menipis</span><strong class="metric-value"><?= (int) $summary['stok_menipis'] ?></strong><span class="metric-foot">Barang dengan stok 5 atau kurang</span></article>
    <article class="metric-card"><div class="metric-top"><span class="metric-icon icon-green">Rp</span><span class="metric-trend">Nilai persediaan</span></div><span class="metric-label">Estimasi modal</span><strong class="metric-value metric-currency"><?= h(formatRupiah($summary['nilai_persediaan'])) ?></strong><span class="metric-foot">Harga beli dikali stok</span></article>
</section>

<section class="dashboard-grid">
    <article class="panel data-panel">
        <div class="panel-heading"><div><h2>Barang terbaru</h2><p>Data yang terakhir ditambahkan ke inventaris.</p></div><a class="text-link" href="<?= h(route_url('barang/list')) ?>">Lihat semua <span>→</span></a></div>
        <?php if ($recent === []): ?>
            <div class="empty-panel"><span class="empty-icon">▤</span><h3>Belum ada barang</h3><p>Tambahkan data pertama untuk mulai mengelola inventaris.</p><a class="button button-primary" href="<?= h(route_url(is_logged_in() ? 'barang/add' : 'auth/login')) ?>">Tambah barang</a></div>
        <?php else: ?>
            <div class="recent-list">
                <?php foreach ($recent as $item): ?>
                    <div class="recent-item"><span class="item-avatar"><?= h(strtoupper(substr((string) $item['nama'], 0, 1))) ?></span><div class="recent-name"><strong><?= h($item['nama']) ?></strong><small><?= h($item['kategori']) ?> · ID <?= (int) $item['id_barang'] ?></small></div><div class="recent-price"><strong><?= h(formatRupiah($item['harga_jual'])) ?></strong><small><?= (int) $item['stok'] ?> unit</small></div></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </article>
    <article class="panel stock-panel">
        <div class="panel-heading"><div><h2>Perlu diisi ulang</h2><p>Barang dengan persediaan terbatas.</p></div><span class="panel-count"><?= count($lowStock) ?></span></div>
        <?php if ($lowStock === []): ?>
            <div class="stock-empty"><span class="success-check">✓</span><p>Semua stok dalam kondisi aman.</p></div>
        <?php else: ?>
            <div class="stock-list">
                <?php foreach ($lowStock as $item): ?>
                    <div class="stock-item"><div><strong><?= h($item['nama']) ?></strong><small><?= h($item['kategori']) ?></small></div><span class="stock-qty <?= (int) $item['stok'] <= 2 ? 'stock-critical' : '' ?>"><?= (int) $item['stok'] ?> unit</span></div>
                <?php endforeach; ?>
            </div>
            <a class="text-link stock-link" href="<?= h(route_url('barang/list', ['stok' => 'menipis'])) ?>">Periksa daftar barang <span>→</span></a>
        <?php endif; ?>
    </article>
</section>

<section class="guide-strip"><span class="guide-icon">✦</span><div><strong>Kelola persediaan tanpa berpindah halaman</strong><p>Gunakan pencarian dan kategori pada halaman Barang untuk menemukan item dengan cepat.</p></div><a class="text-link" href="<?= h(route_url('barang/list')) ?>">Buka inventaris <span>→</span></a></section>
