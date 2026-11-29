# Lab 9 — PHP Modular

RuangStok adalah aplikasi inventaris sederhana yang dibangun sebagai proyek Praktikum 9. Aplikasi menyatukan latihan pemuatan file PHP, template halaman, library function, routing whitelist, CRUD Praktikum 8, dan tantangan mandiri dalam satu pengalaman web. Struktur dan fitur tetap menunjukkan materi modularisasi dari Modul 9.

> **Catatan screenshot:** folder `screenshots/` disiapkan untuk bukti praktik. Slot nama gambar di bawah ini akan diisi setelah screenshot aplikasi diambil; saat ini README belum mengklaim screenshot sudah tersedia.

## Persiapan

### Kebutuhan

- XAMPP dengan Apache dan MySQL aktif.
- PHP 8.1+ dengan ekstensi `mysqli` dan `fileinfo`.
- Browser dan editor kode.
- Apache mengizinkan `.htaccess` dan `mod_rewrite` agar URL ringkas berfungsi.

### 1. Menyiapkan database

1. Buka XAMPP Control Panel, lalu jalankan Apache dan MySQL.
2. Buka `http://localhost/phpmyadmin/`.
3. Pilih tab **SQL**, lalu jalankan isi file `database.sql`.
4. Script membuat database `latihan1`, tabel `data_barang`, dan tiga data contoh jika nama data tersebut belum ada.
5. Periksa `config/app.php` jika nama pengguna atau kata sandi MySQL lokal berbeda dari konfigurasi XAMPP standar (`root` tanpa kata sandi).

**Slot screenshot:** `screenshots/01-database-latihan1.png` — database dan tabel `data_barang` terlihat di phpMyAdmin.

### 2. Menyiapkan folder project

Simpan folder project dengan nama `lab9web_php_modular` di `C:\xampp\htdocs`. Pastikan `RewriteBase` di `.htaccess` berisi `/lab9web_php_modular/`. Buka `http://localhost/lab9web_php_modular/`.

**Slot screenshot:** `screenshots/02-struktur-project.png` — struktur folder project di editor atau File Explorer.

### Struktur direktori

```text
lab9web_php_modular/
├── .htaccess
├── database.sql
├── index.php
├── config/
│   ├── app.php
│   ├── bootstrap.php
│   └── database.php
├── helpers/
│   └── functions.php
├── views/
│   ├── header.php
│   ├── footer.php
│   ├── home.php
│   ├── profil.php
│   ├── kontak.php
│   ├── functions-demo.php
│   ├── 404.php
│   └── partials/product-form.php
├── modules/
│   ├── latihan/
│   │   ├── pesan.php
│   │   ├── include-demo.php
│   │   └── require-demo.php
│   ├── auth/login.php
│   └── barang/{list,add,edit,delete}.php
├── assets/css/style.css
├── uploads/
└── screenshots/
```

## Langkah Praktik

### A. Memuat file dengan `include`

Halaman `/latihan/include` memuat `modules/latihan/pesan.php`. Tautan **Uji file tersedia** menunjukkan isi file. Tautan **Uji file hilang** sengaja menunjuk nama file yang tidak ada: PHP memberi peringatan `include`, tetapi instruksi sesudah pemanggilan masih berjalan.

Potongan utama:

```php
$filePesan = isset($_GET['missing'])
    ? __DIR__ . '/pesan-tidak-ada.php'
    : __DIR__ . '/pesan.php';
include $filePesan;
echo 'Sesudah include';
```

**Slot screenshot:** `screenshots/03a-include-file-tersedia.png` — isi `pesan.php` berhasil dimuat.

**Slot screenshot:** `screenshots/03b-include-file-hilang.png` — peringatan file hilang dan teks sesudah `include` tetap tampil.

### B. Memuat file dengan `require`

Halaman `/latihan/require` memakai file contoh yang sama tetapi dengan `require`. Saat file tersedia, isi berhasil ditampilkan. Saat file tidak ditemukan, PHP menghasilkan error dan menghentikan eksekusi, sehingga teks sesudah `require` tidak tampil. Tautan file hilang disediakan untuk demonstrasi materi.

**Slot screenshot:** `screenshots/04a-require-file-tersedia.png` — isi file berhasil dimuat dengan `require`.

**Slot screenshot:** `screenshots/04b-require-file-hilang.png` — demonstrasi kegagalan pemuatan `require`.

### C. Template halaman bersama

Router selalu memanggil `views/header.php` sebelum isi halaman dan `views/footer.php` sesudahnya. Header menyediakan identitas, menu navigasi, status login, serta pesan flash; footer menutup layout. Konten Dashboard, Tentang, Kontak, Utilitas, dan modul barang dipisah ke file tersendiri. Header tetap menempel di atas saat halaman digulir menggunakan `position: sticky; top: 0`.

**Slot screenshot:** `screenshots/05a-template-dashboard.png` — Dashboard menggunakan header dan menu bersama.

**Slot screenshot:** `screenshots/05b-template-tentang-kontak.png` — halaman Tentang dan Kontak menggunakan layout yang sama.

**Slot screenshot:** `screenshots/05c-header-sticky.png` — menu tetap menempel ketika halaman digulir.

### D. Library function

`config/bootstrap.php` memuat `helpers/functions.php` satu kali menggunakan `require_once`. Halaman Utilitas menampilkan contoh hasil function.

| Function                        | Kegunaan                  | Contoh hasil                             |
| ------------------------------- | ------------------------- | ---------------------------------------- |
| `formatRupiah($angka)`          | Memformat angka ke Rupiah | `formatRupiah(150000)` → `Rp 150.000`    |
| `hitungDiskon($harga, $persen)` | Menghitung nilai diskon   | Harga Rp 200.000, diskon 15% → Rp 30.000 |
| `validasiEmail($email)`         | Memeriksa format email    | Menghasilkan `true` atau `false`         |
| `ringkasTeks($teks, $batas)`    | Membatasi panjang teks    | Teks panjang dipotong dengan elipsis     |

**Slot screenshot:** `screenshots/06a-library-function.png` — kartu function pada halaman Utilitas.

**Slot screenshot:** `screenshots/06b-validasi-email.png` — contoh email valid dan tidak valid.

### E. Latihan function

Sebagai penerapan function yang dapat dipakai ulang, helper juga menyediakan tiga latihan tambahan berikut.

```php
function konversiCelciusKeFahrenheit(float|int $celsius): float
{
    return ((float) $celsius * 9 / 5) + 32;
}

function tentukanStatusNilai(float|int $nilai): string
{
    // Mengembalikan predikat sesuai rentang nilai.
}

function hitungTotal(float|int $harga, int $jumlah): float
{
    return (float) $harga * max(0, $jumlah);
}
```

Halaman Utilitas memperlihatkan contoh konversi 25°C, predikat nilai 82, dan total tiga barang. Function didefinisikan di helper, lalu dipanggil dari halaman, sehingga rumus tidak perlu ditulis ulang di template.

**Slot screenshot:** `screenshots/07a-konversi-suhu.png` — hasil konversi Celcius ke Fahrenheit.

**Slot screenshot:** `screenshots/07b-status-nilai.png` — hasil penentuan predikat.

**Slot screenshot:** `screenshots/07c-hitung-total.png` — hasil perkalian harga dan jumlah.

### F. Router dan halaman 404

`index.php` memetakan nama rute ke file yang diizinkan dalam array `$routes`. Nilai URL tidak dipakai langsung sebagai path file. Rute yang tidak terdaftar mendapat status HTTP 404 dan menampilkan `views/404.php`.

Contoh rute:

```php
$routes = [
    'home' => __DIR__ . '/views/home.php',
    'profil' => __DIR__ . '/views/profil.php',
    'barang/list' => __DIR__ . '/modules/barang/list.php',
];
```

**Slot screenshot:** `screenshots/08a-router-valid.png` — salah satu halaman berhasil diakses melalui rute.

**Slot screenshot:** `screenshots/08b-router-404.png` — URL rute yang tidak terdaftar menampilkan halaman 404.

### G. Integrasi CRUD barang

Modul barang mempertahankan latihan CRUD database dari Praktikum 8 dan menghubungkannya ke struktur modular. Koneksi MySQLi dibuat sekali di `config/database.php`. File daftar, tambah, ubah, dan hapus berada di `modules/barang/`; form tambah/ubah menggunakan partial bersama. Query menggunakan prepared statement, validasi input dijalankan di server, dan operasi perubahan data memakai token CSRF.

Daftar dan form barang memerlukan login. Kredensial demo lokal di `config/app.php`:

- Username: `admin`
- Password: `lab9admin`

Ganti nilai demo sebelum aplikasi dipakai pada server lain.

**Slot screenshot:** `screenshots/09a-login.png` — form login aplikasi.

**Slot screenshot:** `screenshots/09b-barang-list.png` — daftar barang dan pencarian/filter.

**Slot screenshot:** `screenshots/09c-barang-tambah.png` — form tambah serta hasil data tersimpan.

**Slot screenshot:** `screenshots/09d-barang-ubah.png` — form ubah dan data setelah diperbarui.

**Slot screenshot:** `screenshots/09e-barang-hapus.png` — konfirmasi hapus dan hasil setelah penghapusan.

### H. Tantangan mandiri

- **Menu aktif:** header menandai menu sesuai rute aktif, termasuk halaman di dalam `barang/*`.
- **Pesan flash:** `flash_set()` menyimpan pesan status pada sesi dan `flash_take()` menampilkannya satu kali.
- **Pembatasan akses:** rute CRUD memeriksa sesi sebelum modul dimuat. Logout menggunakan metode POST.
- **URL rewrite:** `.htaccess` meneruskan URL ringkas ke router, misalnya `/barang/list`. Bentuk query string tetap dapat dipakai jika rewrite belum tersedia.
- **Tampilan responsif:** stylesheet menyesuaikan navigasi, kartu, form, tabel, dan halaman untuk layar kecil.

**Slot screenshot:** `screenshots/10a-menu-aktif-flash.png` — menu aktif dan pesan status sesudah aksi.

**Slot screenshot:** `screenshots/10b-akses-login.png` — akses CRUD diarahkan ke login saat belum masuk.

**Slot screenshot:** `screenshots/10c-url-bersih.png` — halaman dibuka dengan URL ringkas.

**Slot screenshot:** `screenshots/10d-tampilan-mobile.png` — tampilan aplikasi pada lebar mobile.

## Daftar Rute

| URL ringkas           | Fungsi                              | Akses  |
| --------------------- | ----------------------------------- | ------ |
| `/`                   | Dashboard                           | Publik |
| `/profil`             | Tentang aplikasi                    | Publik |
| `/kontak`             | Form kontak dengan validasi email   | Publik |
| `/functions`          | Contoh library dan latihan function | Publik |
| `/latihan/include`    | Demo `include`                      | Publik |
| `/latihan/require`    | Demo `require`                      | Publik |
| `/auth/login`         | Login                               | Publik |
| `/barang/list`        | Daftar barang                       | Login  |
| `/barang/add`         | Tambah barang                       | Login  |
| `/barang/edit?id=1`   | Ubah barang berdasar ID             | Login  |
| `/barang/delete?id=1` | Konfirmasi/hapus barang             | Login  |
| `/auth/logout`        | Keluar dari aplikasi melalui POST   | Login  |

Jika rewrite belum aktif, router juga menerima query seperti `index.php?page=profil` dan `index.php?page=barang/list`.

## Pemeriksaan Hasil

1. Impor `database.sql`, buka Dashboard, lalu navigasikan halaman Tentang, Kontak, dan Utilitas.
2. Coba kedua demo file tersedia dan file hilang untuk `include` dan `require`.
3. Coba contoh function pada Utilitas, termasuk email valid dan tidak valid.
4. Buka alamat acak untuk memastikan tampilan 404 digunakan.
5. Buka rute barang saat logout, lalu login dan jalankan alur tambah, ubah, serta hapus.
6. Periksa pesan status, menu aktif, URL ringkas, header sticky, dan tampilan di layar mobile.

## Kendala Umum

| Kendala                             | Solusi                                                                     |
| ----------------------------------- | -------------------------------------------------------------------------- |
| Koneksi database gagal              | Pastikan MySQL hidup, impor `database.sql`, lalu periksa `config/app.php`. |
| URL ringkas menghasilkan 404 Apache | Aktifkan `mod_rewrite`, izinkan `.htaccess`, dan periksa `RewriteBase`.    |
| Function dideklarasikan berulang    | Pastikan bootstrap memakai `require_once` untuk library.                   |
| Rute barang kembali ke Login        | Masuk melalui `/auth/login`; sesi mungkin belum ada atau sudah berakhir.   |
| Gambar tidak dapat diunggah         | Gunakan JPG, PNG, atau WebP dengan ukuran maksimal 2 MB.                   |
