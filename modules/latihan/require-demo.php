<section class="page-heading">
    <div>
        <h1>Praktik require</h1>
        <p>Uji perilaku pemanggilan file wajib ketika file tersedia atau tidak ditemukan.</p>
    </div>
    <span class="heading-decoration demo" aria-hidden="true">&lt;?php</span>
</section>
<section class="panel content-panel include-demo">
    <p><a class="button button-outline" href="<?= h(route_url('latihan/require')) ?>">Uji file tersedia</a> <a
            class="button button-danger" href="<?= h(route_url('latihan/require', ['missing' => 1])) ?>">Uji file
            hilang</a></p>
    <div class="demo-output"><strong>Sebelum require</strong>
        <?php
        $filePesan = isset($_GET['missing']) ? __DIR__ . '/pesan-tidak-ada.php' : __DIR__ . '/pesan.php';
        require $filePesan;
        ?>
        <strong>Sesudah require</strong>
    </div>
    <p>Jika file tidak ditemukan, <code>require</code> menghentikan eksekusi sehingga teks sesudahnya tidak tampil.</p>
</section>