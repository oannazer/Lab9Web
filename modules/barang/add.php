<?php
$values = ['nama' => '', 'kategori' => '', 'harga_jual' => '', 'harga_beli' => '', 'stok' => ''];
$errors = [];
$product = [];
$formTitle = 'Tambah Barang';
$formAction = route_url('barang/add');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    [$values, $errors] = validasiBarang($_POST);
    $newImage = null;
    try {
        if ($errors === []) {
            $newImage = simpanGambarBarang($_FILES['gambar'] ?? null);
            $statement = $conn->prepare('INSERT INTO data_barang (nama, kategori, harga_jual, harga_beli, stok, gambar) VALUES (?, ?, ?, ?, ?, ?)');
            $statement->bind_param('ssddis', $values['nama'], $values['kategori'], $values['harga_jual'], $values['harga_beli'], $values['stok'], $newImage);
            $statement->execute();
            $statement->close();
            flash_set('success', 'Barang baru berhasil ditambahkan.');
            redirect_to('barang/list');
        }
    } catch (mysqli_sql_exception $exception) {
        if ($newImage !== null) {
            hapusGambarBarang($newImage);
        }
        error_log('Create product error: ' . $exception->getMessage());
        $errors[] = 'Barang belum dapat disimpan. Periksa koneksi dan struktur database.';
    } catch (RuntimeException $exception) {
        $errors[] = $exception->getMessage();
    } catch (Throwable $exception) {
        if ($newImage !== null) {
            hapusGambarBarang($newImage);
        }
        error_log('Create product error: ' . $exception->getMessage());
        $errors[] = 'Barang belum dapat disimpan. Periksa koneksi dan struktur database.';
    }
}
require __DIR__ . '/../../views/partials/product-form.php';
