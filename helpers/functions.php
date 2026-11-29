<?php
declare(strict_types=1);

function h(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function formatRupiah(float|int|string $angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

function hitungDiskon(float|int $harga, float|int $persen = 10): float
{
    return (float) $harga * ((float) $persen / 100);
}

function validasiEmail(string $email): bool
{
    return filter_var(trim($email), FILTER_VALIDATE_EMAIL) !== false;
}

function ringkasTeks(string $teks, int $batas = 90): string
{
    $teks = trim($teks);
    if ($batas < 1) {
        return '';
    }
    $length = function_exists('mb_strlen') ? mb_strlen($teks, 'UTF-8') : strlen($teks);
    if ($length <= $batas) {
        return $teks;
    }
    $ringkasan = function_exists('mb_substr')
        ? mb_substr($teks, 0, $batas - 1, 'UTF-8')
        : substr($teks, 0, $batas - 1);
    return rtrim($ringkasan) . '…';
}

function konversiCelciusKeFahrenheit(float|int $celsius): float
{
    return ((float) $celsius * 9 / 5) + 32;
}

function tentukanStatusNilai(float|int $nilai): string
{
    $nilai = (float) $nilai;
    return match (true) {
        $nilai >= 85 => 'A - Sangat baik',
        $nilai >= 75 => 'B - Baik',
        $nilai >= 65 => 'C - Cukup',
        $nilai >= 50 => 'D - Perlu ditingkatkan',
        default => 'E - Belum lulus',
    };
}

function hitungTotal(float|int $harga, int $jumlah): float
{
    return (float) $harga * max(0, $jumlah);
}

function project_base_path(): string
{
    $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    $directory = rtrim(dirname($script), '/.');
    return $directory === '' ? '' : $directory;
}

function route_url(string $page = 'home', array $query = []): string
{
    $base = project_base_path();
    $path = $page === 'home'
        ? $base . '/'
        : $base . '/' . implode('/', array_map('rawurlencode', explode('/', trim($page, '/'))));
    if ($query !== []) {
        $path .= '?' . http_build_query($query);
    }
    return $path;
}

function asset_url(string $path): string
{
    return project_base_path() . '/' . ltrim($path, '/');
}

function redirect_to(string $page = 'home', array $query = []): never
{
    header('Location: ' . route_url($page, $query));
    exit;
}

function is_logged_in(): bool
{
    return isset($_SESSION['user']) && is_string($_SESSION['user']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash_set('error', 'Silakan login terlebih dahulu untuk membuka modul barang.');
        redirect_to('auth/login');
    }
}

function flash_set(string $type, string $message): void
{
    $_SESSION['_flash'] = ['type' => $type, 'message' => $message];
}

function flash_take(): ?array
{
    $message = $_SESSION['_flash'] ?? null;
    unset($_SESSION['_flash']);
    return is_array($message) ? $message : null;
}

function csrf_token(): string
{
    if (!isset($_SESSION['_csrf']) || !is_string($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . h(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $sent = $_POST['_csrf'] ?? '';
    $stored = $_SESSION['_csrf'] ?? '';
    if (!is_string($sent) || !is_string($stored) || $stored === '' || !hash_equals($stored, $sent)) {
        http_response_code(419);
        exit('Sesi formulir tidak valid atau sudah kedaluwarsa. Muat ulang halaman, lalu coba lagi.');
    }
}

function validasiBarang(array $input): array
{
    $nama = trim((string) ($input['nama'] ?? ''));
    $kategori = trim((string) ($input['kategori'] ?? ''));
    $hargaJual = trim((string) ($input['harga_jual'] ?? ''));
    $hargaBeli = trim((string) ($input['harga_beli'] ?? ''));
    $stok = trim((string) ($input['stok'] ?? ''));
    $errors = [];

    $nameLength = function_exists('mb_strlen') ? mb_strlen($nama, 'UTF-8') : strlen($nama);
    if ($nama === '' || $nameLength > 30) {
        $errors[] = 'Nama barang wajib diisi dan maksimal 30 karakter.';
    }
    if (!in_array($kategori, ['Komputer', 'Elektronik', 'Hand Phone'], true)) {
        $errors[] = 'Pilih kategori barang yang tersedia.';
    }
    foreach (['Harga jual' => $hargaJual, 'Harga beli' => $hargaBeli] as $label => $value) {
        if (!preg_match('/^\d{1,10}$/', $value)) {
            $errors[] = $label . ' harus berupa bilangan bulat 0 sampai 9999999999.';
        }
    }
    if (!preg_match('/^\d{1,4}$/', $stok)) {
        $errors[] = 'Stok harus berupa bilangan bulat 0 sampai 9999.';
    }

    return [
        [
            'nama' => $nama,
            'kategori' => $kategori,
            'harga_jual' => $hargaJual,
            'harga_beli' => $hargaBeli,
            'stok' => $stok,
        ],
        $errors
    ];
}

function cariBarang(mysqli $conn, int $id): ?array
{
    $statement = $conn->prepare('SELECT id_barang, kategori, nama, gambar, harga_beli, harga_jual, stok FROM data_barang WHERE id_barang = ?');
    $statement->bind_param('i', $id);
    $statement->execute();
    $row = $statement->get_result()->fetch_assoc();
    $statement->close();
    return $row ?: null;
}

function simpanGambarBarang(?array $file): ?string
{
    if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'] ?? '')) {
        throw new RuntimeException('Berkas gambar gagal diunggah.');
    }
    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        throw new RuntimeException('Ukuran gambar maksimal 2 MB.');
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($extensions[$mime])) {
        throw new RuntimeException('Format gambar harus JPG, PNG, atau WebP.');
    }
    $directory = __DIR__ . '/../uploads';
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        throw new RuntimeException('Folder uploads tidak dapat dibuat.');
    }
    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) {
        throw new RuntimeException('Gambar tidak dapat disimpan.');
    }
    return $filename;
}

function hapusGambarBarang(?string $filename): void
{
    if ($filename === null || !preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $filename)) {
        return;
    }
    $path = __DIR__ . '/../uploads/' . $filename;
    if (is_file($path)) {
        unlink($path);
    }
}

function urlGambarBarang(?string $storedName): ?string
{
    if (!$storedName) {
        return null;
    }
    if (str_starts_with($storedName, 'gambar/')) {
        $legacyName = basename($storedName);
        return asset_url('gambar/' . rawurlencode($legacyName));
    }
    return asset_url('uploads/' . rawurlencode(basename($storedName)));
}
