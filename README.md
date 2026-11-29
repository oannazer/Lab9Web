# Langkah Praktikum 9 - PHP Modular

**Nama:** Oan Najmi Zertho  
**NIM/Kelas:** 321510027 / I.25.3A  
**Prodi:** Teknik Informatika  
**Mata Kuliah:** Pemrograman Web  
**Dosen:** Agung Nugroho S.Kom, M.Kom

## Tujuan Praktikum

1. Memahami pemanggilan file menggunakan `include`, `require`, dan `require_once`.
2. Memisahkan template dan halaman ke dalam file yang terstruktur.
3. Membuat library function yang dapat digunakan ulang.
4. Membuat router dengan daftar rute yang diizinkan.
5. Memindahkan project CRUD Praktikum 8 ke dalam struktur modular.
6. Menerapkan menu aktif, pesan status, pembatasan login, dan URL rewrite.

## Langkah Kerja

### 1. Menyiapkan struktur project modular

Gunakan database dan project Praktikum 8 yang sudah tersedia sebagai dasar. Siapkan folder project Lab 9 bernama `lab9web_php_modular` di `C:\xampp\htdocs`, lalu susun file program ke dalam folder konfigurasi, helper, halaman, modul, dan aset.

```text
lab9web_php_modular/
|-- .htaccess
|-- database.sql
|-- index.php
|-- config/
|   |-- app.php
|   |-- bootstrap.php
|   |-- database.php
|-- helpers/
|   |-- functions.php
|-- views/
|   |-- header.php
|   |-- footer.php
|   |-- home.php
|   |-- profil.php
|   |-- kontak.php
|   |-- functions-demo.php
|   |-- 404.php
|   |-- partials/product-form.php
|-- modules/
|   |-- latihan/
|   |-- auth/
|   |-- barang/
|-- assets/css/style.css
|-- uploads/
|-- screenshots/
```

Folder `config` menyimpan pengaturan aplikasi dan koneksi. Folder `helpers` menyimpan function umum. Folder `views` menyimpan halaman dan template. Folder `modules` menyimpan fitur latihan, login, dan barang.

![Struktur folder modular Lab 9](screenshots/01-struktur-project.png)

### 2. Memuat file menggunakan include

Buat file `modules/latihan/pesan.php` untuk menampilkan sebuah pesan. Halaman `include-demo.php` memuat file tersebut menggunakan `include`.

```php
$filePesan = __DIR__ . '/pesan.php';
include $filePesan;
echo 'Sesudah include';
```

Uji tautan file tersedia dan file hilang. Ketika file tidak ditemukan, `include` memberikan peringatan, tetapi program setelah pemanggilan tetap berjalan.

![Include berhasil memuat file](screenshots/02a-include-tersedia.png)

![Include saat file tidak ditemukan](screenshots/02b-include-hilang.png)

### 3. Memuat file menggunakan require

Gunakan file pesan yang sama, tetapi muat dari `require-demo.php` memakai `require`.

```php
$filePesan = __DIR__ . '/pesan.php';
require $filePesan;
echo 'Sesudah require';
```

Jika file tidak ditemukan, `require` menghentikan eksekusi halaman. Bandingkan hasilnya dengan percobaan `include` pada langkah sebelumnya.

![Require berhasil memuat file](screenshots/03a-require-tersedia.png)

![Require saat file tidak ditemukan](screenshots/03b-require-hilang.png)

### 4. Membuat template header dan footer

Pisahkan bagian halaman yang sama ke `views/header.php` dan `views/footer.php`. Header memuat awal dokumen HTML, nama aplikasi, navigasi, status login, dan pesan status. Footer menutup struktur halaman. Router memanggil kedua file ini untuk setiap halaman.

Navigasi utama berisi Dashboard, Barang, Utilitas, Tentang, dan Kontak. Header menggunakan `position: sticky` dan `top: 0` agar tetap berada di atas saat halaman digulir.

![Dashboard menggunakan template bersama](screenshots/04a-template-dashboard.png)

![Halaman Tentang dan Kontak menggunakan template yang sama](screenshots/04b-template-halaman.png)

![Navigasi tetap di atas saat halaman digulir](screenshots/04c-header-sticky.png)

### 5. Membuat library function

Pindahkan function umum ke `helpers/functions.php`. Muat library dari `config/bootstrap.php` menggunakan `require_once` agar definisinya hanya dimuat sekali.

| Function                        | Kegunaan                              | Contoh                                           |
| ------------------------------- | ------------------------------------- | ------------------------------------------------ |
| `formatRupiah($angka)`          | Menampilkan angka dalam format Rupiah | `formatRupiah(150000)` menghasilkan `Rp 150.000` |
| `hitungDiskon($harga, $persen)` | Menghitung nilai diskon               | Diskon 15 persen dari 200000 adalah 30000        |
| `validasiEmail($email)`         | Memeriksa format alamat email         | Menghasilkan nilai benar atau salah              |
| `ringkasTeks($teks, $batas)`    | Membatasi panjang teks                | Teks panjang dipotong sesuai batas               |

![Library function pada halaman Utilitas](screenshots/05a-library-function.png)

![Pemeriksaan email valid dan tidak valid](screenshots/05b-validasi-email.png)

### 6. Mengerjakan latihan function

Tambahkan function latihan pada file helper, lalu panggil dari halaman Utilitas. Contoh function konversi suhu:

```php
function konversiCelciusKeFahrenheit(float|int $celsius): float
{
    return ((float) $celsius * 9 / 5) + 32;
}
```

Function `tentukanStatusNilai()` menentukan predikat berdasarkan nilai. Function `hitungTotal()` mengalikan harga dengan jumlah. Dengan meletakkan rumus di helper, halaman dapat menggunakan hasilnya tanpa menulis ulang proses.

![Hasil konversi suhu](screenshots/06a-konversi-suhu.png)

![Hasil penentuan status nilai](screenshots/06b-status-nilai.png)

![Hasil penghitungan total](screenshots/06c-hitung-total.png)

### 7. Membuat router dan halaman 404

Pusatkan pemilihan halaman di `index.php`. Array `$routes` menghubungkan nama rute dengan file yang diizinkan. Jika rute tidak ada di dalam daftar, router menampilkan halaman 404.

```php
$routes = [
    'home' => __DIR__ . '/views/home.php',
    'profil' => __DIR__ . '/views/profil.php',
    'barang/list' => __DIR__ . '/modules/barang/list.php',
];
```

Nilai URL tidak digunakan langsung sebagai alamat file. Cara ini membatasi halaman yang dapat dimuat oleh router.

![Halaman dapat dibuka melalui router](screenshots/07a-router-valid.png)

![Halaman 404 untuk rute yang tidak tersedia](screenshots/07b-router-404.png)

### 8. Memindahkan koneksi lama ke konfigurasi modular

Pindahkan pengaturan koneksi yang sudah digunakan di Praktikum 8 ke `config/app.php`. File `config/database.php` membuat koneksi MySQLi, sedangkan `config/bootstrap.php` memuat koneksi dan helper untuk digunakan oleh halaman.

Langkah ini hanya menata lokasi kode koneksi. Database dan tabel tidak dibuat ulang. Pertahankan pengaturan database yang sudah digunakan pada Praktikum 8.

![Pengaturan koneksi terpisah dari file halaman](screenshots/08-koneksi-modular.png)

### 9. Memindahkan CRUD Praktikum 8 ke modul barang

Pindahkan file daftar, tambah, ubah, dan hapus dari Praktikum 8 ke `modules/barang/`. Hubungkan halaman tersebut ke router dan gunakan koneksi bersama dari bootstrap. Form tambah dan ubah menggunakan partial `views/partials/product-form.php`.

Perilaku CRUD dan isi database tetap mengikuti Praktikum 8. Fokus langkah ini adalah memisahkan file dan menggunakan komponen bersama, bukan mengulang pembuatan database atau penjelasan operasi CRUD.

![Daftar barang dimuat sebagai modul](screenshots/09a-modul-barang.png)

![Form tambah dan ubah menggunakan partial bersama](screenshots/09b-form-modular.png)

### 10. Menambahkan login dan pembatasan akses

Halaman login berada di `modules/auth/login.php`. Router memeriksa sesi sebelum memuat daftar atau form barang. Jika pengguna belum login, aplikasi mengarahkannya ke halaman login.

Akun demo praktikum di `config/app.php` adalah `admin` dengan kata sandi `lab9admin`.

![Halaman login](screenshots/10a-login.png)

![Halaman barang meminta login sebelum dibuka](screenshots/10b-akses-login.png)

### 11. Mengerjakan tantangan mandiri

Terapkan fitur tambahan berikut pada aplikasi modular.

| Tantangan          | Implementasi                                                                    |
| ------------------ | ------------------------------------------------------------------------------- |
| Menu aktif         | Header memberi penanda pada menu sesuai rute yang dibuka.                       |
| Pesan status       | `flash_set()` menyimpan pesan sesi dan `flash_take()` menampilkannya satu kali. |
| Pembatasan akses   | Router memastikan pengguna sudah login sebelum memuat modul barang.             |
| URL rewrite        | `.htaccess` meneruskan URL ringkas ke router di `index.php`.                    |
| Tampilan responsif | CSS menyesuaikan navigasi, kartu, tabel, dan form untuk layar kecil.            |

![Menu aktif dan pesan status](screenshots/11a-menu-flash.png)

![Halaman menggunakan URL ringkas](screenshots/11b-url-rewrite.png)

![Tampilan aplikasi pada layar mobile](screenshots/11c-tampilan-mobile.png)

### 12. Memeriksa hasil praktikum

1. Buka halaman Dashboard, Tentang, Kontak, dan Utilitas melalui router.
2. Uji pemuatan file tersedia dan file hilang untuk `include` dan `require`.
3. Periksa hasil function pada halaman Utilitas.
4. Buka rute yang tidak terdaftar dan pastikan halaman 404 tampil.
5. Buka halaman Barang dan pastikan modul Praktikum 8 dapat dimuat oleh router.
6. Periksa menu aktif, pesan status, URL ringkas, header sticky, dan tampilan mobile.

![Hasil pemeriksaan aplikasi modular](screenshots/12-hasil-pemeriksaan.png)

## Daftar Rute

| URL                   | Fungsi                         | Akses  |
| --------------------- | ------------------------------ | ------ |
| `/`                   | Dashboard inventaris           | Publik |
| `/profil`             | Informasi aplikasi             | Publik |
| `/kontak`             | Form kontak dan validasi email | Publik |
| `/functions`          | Library dan latihan function   | Publik |
| `/latihan/include`    | Demo `include`                 | Publik |
| `/latihan/require`    | Demo `require`                 | Publik |
| `/auth/login`         | Login aplikasi                 | Publik |
| `/barang/list`        | Daftar barang                  | Login  |
| `/barang/add`         | Tambah barang                  | Login  |
| `/barang/edit?id=1`   | Ubah barang berdasarkan ID     | Login  |
| `/barang/delete?id=1` | Konfirmasi dan hapus barang    | Login  |
| `/auth/logout`        | Keluar dari aplikasi           | Login  |

Jika URL rewrite belum aktif, router dapat dipanggil menggunakan bentuk `index.php?page=profil`.

## Kendala dan Solusi

| Kendala                                | Solusi                                                                                     |
| -------------------------------------- | ------------------------------------------------------------------------------------------ |
| Koneksi aplikasi gagal                 | Periksa pengaturan koneksi yang digunakan pada Praktikum 8 di `config/app.php`.            |
| URL ringkas tidak terbuka              | Pastikan `mod_rewrite` aktif, `.htaccess` diizinkan, dan `RewriteBase` sesuai nama folder. |
| Function terdefinisi lebih dari sekali | Muat library dengan `require_once` dari bootstrap.                                         |
| Halaman Barang kembali ke Login        | Login kembali karena sesi mungkin sudah berakhir.                                          |
