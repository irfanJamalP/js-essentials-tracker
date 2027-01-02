<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../sesi-8-php-db/db.php';

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

function redirectBack(string $status, string $message, string $target = 'index.php'): never
{
    $sep = str_contains($target, '?') ? '&' : '?';
    $qs = http_build_query(['status' => $status, 'message' => $message]);
    header("Location: {$target}{$sep}{$qs}");
    exit;
}

function handleImageUpload(array $file): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload gambar gagal (kode error: ' . (int) $file['error'] . ').');
    }
    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        throw new RuntimeException('Ukuran gambar maksimal 2 MB.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file((string) $file['tmp_name']);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Format gambar harus JPG, PNG, atau WEBP.');
    }

    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    $filename = 'prod_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
    $dest = $uploadDir . '/' . $filename;
    if (!move_uploaded_file((string) $file['tmp_name'], $dest)) {
        throw new RuntimeException('Gagal menyimpan file gambar ke folder uploads.');
    }

    return 'uploads/' . $filename;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectBack('err', 'Metode request tidak valid.');
}

$action = (string) ($_POST['action'] ?? '');

// --- CART ACTIONS (tidak wajib akses DB tulis) ---
if ($action === 'cart_add') {
    $productId = (int) ($_POST['product_id'] ?? 0);
    if ($productId <= 0 || !($pdo instanceof PDO)) {
        redirectBack('err', 'Produk tidak valid atau koneksi database belum aktif.');
    }

    $stmt = $pdo->prepare('SELECT id, nama_produk, harga, stok FROM products WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $productId]);
    $product = $stmt->fetch();

    if (!$product) {
        redirectBack('err', 'Produk tidak ditemukan di database.');
    }
    if ((int) $product['stok'] <= 0) {
        redirectBack('err', 'Stok produk sedang habis.');
    }

    $currentQty = (int) ($_SESSION['cart'][$productId]['qty'] ?? 0);
    $newQty = min($currentQty + 1, (int) $product['stok']);

    $_SESSION['cart'][$productId] = [
        'id'    => (int) $product['id'],
        'nama'  => (string) $product['nama_produk'],
        'harga' => (int) $product['harga'],
        'qty'   => $newQty,
    ];

    redirectBack('ok', 'Produk "' . $product['nama_produk'] . '" ditambahkan ke keranjang.');
}

if ($action === 'cart_update') {
    $productId = (int) ($_POST['product_id'] ?? 0);
    $qty = (int) ($_POST['qty'] ?? 1);
    if ($productId > 0 && isset($_SESSION['cart'][$productId])) {
        if ($qty <= 0) {
            unset($_SESSION['cart'][$productId]);
        } else {
            $_SESSION['cart'][$productId]['qty'] = $qty;
        }
    }
    redirectBack('ok', 'Jumlah item di keranjang diperbarui.');
}

if ($action === 'cart_remove') {
    $productId = (int) ($_POST['product_id'] ?? 0);
    unset($_SESSION['cart'][$productId]);
    redirectBack('ok', 'Item dihapus dari keranjang.');
}

if ($action === 'cart_clear') {
    $_SESSION['cart'] = [];
    redirectBack('ok', 'Keranjang belanja dikosongkan.');
}

// --- CRUD ACTIONS ---
if (!($pdo instanceof PDO)) {
    redirectBack('err', 'Koneksi database gagal: ' . ($dbError ?? 'MySQL tidak aktif.'));
}

$hasGambarCol = (bool) $pdo->query("SHOW COLUMNS FROM products LIKE 'gambar'")->fetch();
$hasKategoriCol = (bool) $pdo->query("SHOW COLUMNS FROM products LIKE 'kategori'")->fetch();

if ($action === 'create') {
    $nama = trim((string) ($_POST['nama_produk'] ?? ''));
    $kategori = trim((string) ($_POST['kategori'] ?? 'Aksesoris'));
    $hargaRaw = trim((string) ($_POST['harga'] ?? ''));
    $stokRaw = trim((string) ($_POST['stok'] ?? '10'));
    $deskripsi = trim((string) ($_POST['deskripsi'] ?? ''));

    if ($nama === '' || $hargaRaw === '' || $deskripsi === '') {
        redirectBack('err', 'Nama produk, harga, dan deskripsi wajib diisi.');
    }
    if (!ctype_digit($hargaRaw) || (int) $hargaRaw <= 0) {
        redirectBack('err', 'Harga harus angka bulat lebih dari 0.');
    }
    if ($stokRaw === '' || !ctype_digit($stokRaw)) {
        redirectBack('err', 'Stok harus angka bulat >= 0.');
    }

    try {
        $gambarPath = null;
        if ($hasGambarCol && isset($_FILES['gambar'])) {
            $gambarPath = handleImageUpload($_FILES['gambar']);
        }

        if ($hasKategoriCol && $hasGambarCol) {
            $sql = 'INSERT INTO products (nama_produk, kategori, harga, deskripsi, gambar, stok) VALUES (:nama, :kategori, :harga, :deskripsi, :gambar, :stok)';
            $params = [
                ':nama' => $nama,
                ':kategori' => $kategori !== '' ? $kategori : 'Aksesoris',
                ':harga' => (int) $hargaRaw,
                ':deskripsi' => $deskripsi,
                ':gambar' => $gambarPath,
                ':stok' => (int) $stokRaw,
            ];
        } elseif ($hasKategoriCol) {
            $sql = 'INSERT INTO products (nama_produk, kategori, harga, deskripsi, stok) VALUES (:nama, :kategori, :harga, :deskripsi, :stok)';
            $params = [
                ':nama' => $nama,
                ':kategori' => $kategori !== '' ? $kategori : 'Aksesoris',
                ':harga' => (int) $hargaRaw,
                ':deskripsi' => $deskripsi,
                ':stok' => (int) $stokRaw,
            ];
        } else {
            $sql = 'INSERT INTO products (nama_produk, harga, deskripsi, stok) VALUES (:nama, :harga, :deskripsi, :stok)';
            $params = [
                ':nama' => $nama,
                ':harga' => (int) $hargaRaw,
                ':deskripsi' => $deskripsi,
                ':stok' => (int) $stokRaw,
            ];
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        redirectBack('ok', 'Produk "' . $nama . '" berhasil ditambahkan.');
    } catch (Throwable $e) {
        redirectBack('err', 'Gagal menambah produk: ' . $e->getMessage());
    }
}

if ($action === 'update') {
    $id = (int) ($_POST['id'] ?? 0);
    $nama = trim((string) ($_POST['nama_produk'] ?? ''));
    $kategori = trim((string) ($_POST['kategori'] ?? 'Aksesoris'));
    $hargaRaw = trim((string) ($_POST['harga'] ?? ''));
    $stokRaw = trim((string) ($_POST['stok'] ?? '0'));
    $deskripsi = trim((string) ($_POST['deskripsi'] ?? ''));

    if ($id <= 0 || $nama === '' || $hargaRaw === '' || $deskripsi === '') {
        redirectBack('err', 'Data edit tidak lengkap.', "edit.php?id={$id}");
    }
    if (!ctype_digit($hargaRaw) || (int) $hargaRaw <= 0 || !ctype_digit($stokRaw)) {
        redirectBack('err', 'Harga dan stok harus angka bulat valid.', "edit.php?id={$id}");
    }

    try {
        $gambarPath = null;
        if ($hasGambarCol && isset($_FILES['gambar'])) {
            $gambarPath = handleImageUpload($_FILES['gambar']);
        }

        if ($hasKategoriCol && $hasGambarCol && $gambarPath !== null) {
            $sql = 'UPDATE products SET nama_produk = :nama, kategori = :kategori, harga = :harga, deskripsi = :deskripsi, gambar = :gambar, stok = :stok WHERE id = :id';
            $params = [
                ':id' => $id,
                ':nama' => $nama,
                ':kategori' => $kategori !== '' ? $kategori : 'Aksesoris',
                ':harga' => (int) $hargaRaw,
                ':deskripsi' => $deskripsi,
                ':gambar' => $gambarPath,
                ':stok' => (int) $stokRaw,
            ];
        } elseif ($hasKategoriCol) {
            $sql = 'UPDATE products SET nama_produk = :nama, kategori = :kategori, harga = :harga, deskripsi = :deskripsi, stok = :stok WHERE id = :id';
            $params = [
                ':id' => $id,
                ':nama' => $nama,
                ':kategori' => $kategori !== '' ? $kategori : 'Aksesoris',
                ':harga' => (int) $hargaRaw,
                ':deskripsi' => $deskripsi,
                ':stok' => (int) $stokRaw,
            ];
        } else {
            $sql = 'UPDATE products SET nama_produk = :nama, harga = :harga, deskripsi = :deskripsi, stok = :stok WHERE id = :id';
            $params = [
                ':id' => $id,
                ':nama' => $nama,
                ':harga' => (int) $hargaRaw,
                ':deskripsi' => $deskripsi,
                ':stok' => (int) $stokRaw,
            ];
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['nama'] = $nama;
            $_SESSION['cart'][$id]['harga'] = (int) $hargaRaw;
        }

        redirectBack('ok', 'Produk #' . $id . ' berhasil diperbarui.');
    } catch (Throwable $e) {
        redirectBack('err', 'Gagal memperbarui produk: ' . $e->getMessage(), "edit.php?id={$id}");
    }
}

if ($action === 'delete') {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id <= 0) {
        redirectBack('err', 'ID produk tidak valid.');
    }

    try {
        $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
        unset($_SESSION['cart'][$id]);
        redirectBack('ok', 'Produk #' . $id . ' berhasil dihapus.');
    } catch (PDOException $e) {
        redirectBack('err', 'Gagal menghapus produk (cek relasi orders): ' . $e->getMessage());
    }
}

redirectBack('err', 'Aksi tidak dikenali.');