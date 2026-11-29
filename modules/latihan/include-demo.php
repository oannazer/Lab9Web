<section class="page-heading">
    <div>
        <h1>Praktik include</h1>
        <p>Bandingkan halaman saat file tersedia dan saat nama file yang dimuat tidak ditemukan.</p>
    </div>
    <span class="heading-decoration demo" aria-hidden="true">&lt;?php</span>
</section>
<section class="panel content-panel include-demo">
    <p><a class="button button-outline" href="<?= h(route_url('latihan/include')) ?>">Uji file tersedia</a> <a
            class="button button-outline" href="<?= h(route_url('latihan/include', ['missing' => 1])) ?>">Uji file
            hilang</a></p>
    <div class="demo-output"><strong>Sebelum include</strong>
        <?php
        $filePesan = isset($_GET['missing']) ? __DIR__ . '/pesan-tidak-ada.php' : __DIR__ . '/pesan.php';
        include $filePesan;
        ?>
        <strong>Sesudah include</strong>
    </div>
    <p>Jika file tidak ditemukan, <code>include</code> memberi peringatan tetapi kode berikutnya tetap dijalankan.</p>
</section>