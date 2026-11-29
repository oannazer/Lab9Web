<?php
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id || !($product = cariBarang($conn, (int) $id))) {
    http_response_code(404);
    require __DIR__ . '/../../views/404.php';
    return;
}
$values = [
    'nama' => $product['nama'],
    'kategori' => $product['kategori'],
    'harga_jual' => $product['harga_jual'],
    'harga_beli' => $product['harga_beli'],
    'stok' => $product['stok'],
];
$errors = [];
$formTitle = 'Ubah Barang';
$formAction = route_url('barang/edit', ['id' => (int) $id]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    [$values, $errors] = validasiBarang($_POST);
    $newImage = null;
    try {
        if ($errors === []) {
            $newImage = simpanGambarBarang($_FILES['gambar'] ?? null);
            $imageToSave = $newImage ?? $product['gambar'];
            $statement = $conn->prepare('UPDATE data_barang SET nama = ?, kategori = ?, harga_jual = ?, harga_beli = ?, stok = ?, gambar = ? WHERE id_barang = ?');
            $statement->bind_param('ssddisi', $values['nama'], $values['kategori'], $values['harga_jual'], $values['harga_beli'], $values['stok'], $imageToSave, $id);
            $statement->execute();
            $statement->close();
            if ($newImage !== null) {
                hapusGambarBarang((string) $product['gambar']);
            }
            flash_set('success', 'Perubahan data barang berhasil disimpan.');
            redirect_to('barang/list');
        }
    } catch (mysqli_sql_exception $exception) {
        if ($newImage !== null) {
            hapusGambarBarang($newImage);
        }
        error_log('Update product error: ' . $exception->getMessage());
        $errors[] = 'Perubahan belum dapat disimpan. Periksa koneksi dan struktur database.';
    } catch (RuntimeException $exception) {
        $errors[] = $exception->getMessage();
    } catch (Throwable $exception) {
        if ($newImage !== null) {
            hapusGambarBarang($newImage);
        }
        error_log('Update product error: ' . $exception->getMessage());
        $errors[] = 'Perubahan belum dapat disimpan. Periksa koneksi dan struktur database.';
    }
}
require __DIR__ . '/../../views/partials/product-form.php';
