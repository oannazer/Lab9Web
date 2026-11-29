<?php
$contohTeks = 'Function PHP membantu menghindari pengulangan kode dan membuat proses umum bisa digunakan kembali pada halaman lain.';
$contohEmail = (string) ($_GET['email'] ?? 'oanna@example.com');
$teksInput = (string) ($_GET['teks'] ?? 'RuangStok membantu tim mencatat barang dan memantau persediaan dengan alur yang jelas.');
?>
<section class="page-heading">
    <div><h1>Utilitas teks dan harga</h1><p>Function kecil yang dipakai berulang membantu menjaga hasil tetap konsisten di seluruh aplikasi.</p></div>
    <span class="heading-decoration" aria-hidden="true">⌘</span>
</section>
<section class="utility-grid">
    <article class="panel utility-card"><span class="utility-symbol symbol-blue">Rp</span><h2>Format Rupiah</h2><code>formatRupiah($angka)</code><p>Menampilkan angka dengan pemisah ribuan yang mudah dibaca.</p><div class="utility-result"><?= h(formatRupiah(150000)) ?></div></article>
    <article class="panel utility-card"><span class="utility-symbol symbol-violet">%</span><h2>Hitung Diskon</h2><code>hitungDiskon($harga, $persen)</code><p>Contoh potongan 15% dari <?= h(formatRupiah(200000)) ?>.</p><div class="utility-result"><?= h(formatRupiah(hitungDiskon(200000, 15))) ?></div></article>
    <article class="panel utility-card"><span class="utility-symbol symbol-green">@</span><h2>Validasi Email</h2><code>validasiEmail($email)</code><form class="utility-form" method="get" action="<?= h(route_url('functions')) ?>"><input name="email" aria-label="Coba email" type="text" value="<?= h($contohEmail) ?>"><button class="button button-small button-outline" type="submit">Periksa</button></form><div class="validation-result <?= validasiEmail($contohEmail) ? 'is-valid' : 'is-invalid' ?>"><span><?= validasiEmail($contohEmail) ? '✓' : '!' ?></span><?= validasiEmail($contohEmail) ? 'Format email valid' : 'Format email belum valid' ?></div></article>
    <article class="panel utility-card"><span class="utility-symbol symbol-amber">Aa</span><h2>Ringkas Teks</h2><code>ringkasTeks($teks, $batas)</code><p>Memotong teks panjang dengan batas yang ditentukan.</p><div class="utility-result utility-text"><?= h(ringkasTeks($teksInput, 75)) ?></div></article>
</section>
<section class="utility-grid utility-grid-extra">
    <article class="panel utility-card"><span class="utility-symbol symbol-blue">°</span><h2>Konversi Suhu</h2><code>konversiCelciusKeFahrenheit($celsius)</code><p>Mengubah <?= h('25°C') ?> ke Fahrenheit.</p><div class="utility-result"><?= h(number_format(konversiCelciusKeFahrenheit(25), 1, ',', '.')) ?> °F</div></article>
    <article class="panel utility-card"><span class="utility-symbol symbol-green">A</span><h2>Status Nilai</h2><code>tentukanStatusNilai($nilai)</code><p>Menentukan predikat dari nilai yang dimasukkan.</p><div class="utility-result"><?= h(tentukanStatusNilai(82)) ?></div></article>
    <article class="panel utility-card"><span class="utility-symbol symbol-violet">×</span><h2>Hitung Total</h2><code>hitungTotal($harga, $jumlah)</code><p>Total 3 barang dengan harga satuan Rp 150.000.</p><div class="utility-result"><?= h(formatRupiah(hitungTotal(150000, 3))) ?></div></article>
</section>
<section class="panel utility-note"><span class="note-check">✓</span><p>Function utama dan function latihan berada di <code>helpers/functions.php</code>, lalu digunakan ulang pada halaman aplikasi.</p></section>
<section class="panel content-panel include-shortcuts"><h2>Latihan pemuatan file</h2><p>Lihat perbedaan hasil <code>include</code> dan <code>require</code> saat file tersedia atau tidak ditemukan.</p><a class="button button-outline" href="<?= h(route_url('latihan/include')) ?>">Buka latihan include</a> <a class="button button-outline" href="<?= h(route_url('latihan/require')) ?>">Buka latihan require</a></section>
