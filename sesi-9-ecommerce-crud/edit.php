<?php
declare(strict_types=1);

require_once __DIR__ . '/../sesi-8-php-db/db.php';

$id = (int) ($_GET['id'] ?? 0);
$status = $_GET['status'] ?? '';
$message = $_GET['message'] ?? '';
$product = null;

if ($pdo instanceof PDO && $id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $product = $stmt->fetch() ?: null;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Produk — Sesi 9</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <main class="page narrow">
    <header class="header">
      <a class="link" href="index.php">← Kembali ke Katalog &amp; CRUD</a>
      <h1>Edit Produk #<?= $id ?></h1>
    </header>

    <?php if ($message !== ''): ?>
      <div class="alert <?= $status === 'ok' ? 'alert-ok' : 'alert-err' ?>">
        <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
      </div>
    <?php endif; ?>

    <?php if (!$product): ?>
      <div class="alert alert-err">Produk tidak ditemukan atau koneksi database belum aktif.</div>
    <?php else: ?>
      <section class="card">
        <form action="actions.php" method="POST" enctype="multipart/form-data" class="form-grid">
          <input type="hidden" name="action" value="update" />
          <input type="hidden" name="id" value="<?= (int) $product['id'] ?>" />

          <label class="field">
            <span>Nama Produk *</span>
            <input type="text" name="nama_produk" value="<?= htmlspecialchars((string) $product['nama_produk'], ENT_QUOTES, 'UTF-8') ?>" required />
          </label>

          <label class="field">
            <span>Kategori</span>
            <input type="text" name="kategori" value="<?= htmlspecialchars((string) ($product['kategori'] ?? 'Aksesoris'), ENT_QUOTES, 'UTF-8') ?>" />
          </label>

          <label class="field">
            <span>Harga (IDR) *</span>
            <input type="number" name="harga" min="1" value="<?= (int) $product['harga'] ?>" required />
          </label>

          <label class="field">
            <span>Stok *</span>
            <input type="number" name="stok" min="0" value="<?= (int) $product['stok'] ?>" required />
          </label>

          <label class="field full">
            <span>Deskripsi *</span>
            <textarea name="deskripsi" rows="3" required><?= htmlspecialchars((string) $product['deskripsi'], ENT_QUOTES, 'UTF-8') ?></textarea>
          </label>

          <label class="field full">
            <span>Ganti Gambar (opsional, JPG/PNG/WEBP max 2MB)</span>
            <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp" />
          </label>

          <div class="actions full">
            <button type="submit">Simpan Perubahan</button>
          </div>
        </form>
      </section>
    <?php endif; ?>
  </main>
</body>
</html>