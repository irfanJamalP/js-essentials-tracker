<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function redirectWithMessage(string $status, string $message): never
{
    $query = http_build_query([
        'status' => $status,
        'message' => $message,
    ]);
    header("Location: index.php?{$query}");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectWithMessage('err', 'Metode request tidak valid. Gunakan form POST.');
}

// 1. Deklarasi variabel & normalisasi input
$namaProduk = trim((string) ($_POST['nama_produk'] ?? ''));
$hargaRaw   = trim((string) ($_POST['harga'] ?? ''));
$deskripsi  = trim((string) ($_POST['deskripsi'] ?? ''));
$stokRaw    = trim((string) ($_POST['stok'] ?? '10'));

// 3. Validasi sederhana (tidak boleh kosong & angka valid)
if ($namaProduk === '' || $hargaRaw === '' || $deskripsi === '') {
    redirectWithMessage('err', 'Validasi gagal: nama produk, harga, dan deskripsi wajib diisi.');
}

if (!ctype_digit($hargaRaw) || (int) $hargaRaw <= 0) {
    redirectWithMessage('err', 'Validasi gagal: harga harus berupa angka bulat lebih dari 0.');
}

if ($stokRaw === '' || !ctype_digit($stokRaw)) {
    redirectWithMessage('err', 'Validasi gagal: stok harus berupa angka bulat >= 0.');
}

// Operator & percabangan if-else
$harga = (int) $hargaRaw;
$stok  = (int) $stokRaw;

if (mb_strlen($namaProduk) < 3) {
    redirectWithMessage('err', 'Validasi gagal: nama produk minimal 3 karakter.');
} else {
    $statusLabel = $harga >= 1000000 ? 'high-ticket' : 'regular';
}

if (!($pdo instanceof PDO)) {
    redirectWithMessage('err', 'Koneksi database gagal: ' . ($dbError ?? 'MySQL tidak aktif.'));
}

try {
    $sql = 'INSERT INTO products (nama_produk, harga, deskripsi, stok) VALUES (:nama, :harga, :deskripsi, :stok)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nama' => $namaProduk,
        ':harga' => $harga,
        ':deskripsi' => $deskripsi,
        ':stok' => $stok,
    ]);

    redirectWithMessage('ok', "Produk \"{$namaProduk}\" ({$statusLabel}) berhasil disimpan ke database.");
} catch (PDOException $e) {
    redirectWithMessage('err', 'Gagal menyimpan ke database: ' . $e->getMessage());
}
