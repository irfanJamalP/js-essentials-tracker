<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

// Demo dasar PHP: deklarasi variabel, operator, dan if-else
$sessionTitle = 'Modul 8 • Sesi 7';
$taxRate = 0.11;
$samplePrice = 625000;
$sampleWithTax = (int) round($samplePrice + ($samplePrice * $taxRate));
$priceTier = $samplePrice >= 500000 ? 'Premium' : 'Standard';

$flashStatus = $_GET['status'] ?? '';
$flashMessage = $_GET['message'] ?? '';

$products = [];
if ($pdo instanceof PDO) {
    try {
        $stmt = $pdo->query('SELECT id, nama_produk, harga, deskripsi, stok, created_at FROM products ORDER BY id DESC');
        $products = $stmt->fetchAll();
    } catch (PDOException $e) {
        $dbError = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tambah Produk PHP — Sesi 7</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <main class="page">
    <header class="header">
      <div class="top-links">
        <a href="../index.html">← Katalog Sesi 5.5</a>
        <a href="../sesi-6-mysql/schema.sql">Skema Sesi 6</a>
      </div>
      <span class="badge"><?= htmlspecialchars($sessionTitle, ENT_QUOTES, 'UTF-8') ?></span>
      <h1>Form Input &amp; Validasi Produk (PHP + MySQL)</h1>
      <p>
        Terhubung ke database <code>ecommerce_bootcamp</code> dari Sesi 6. Contoh operator PHP:
        Rp <?= number_format($samplePrice, 0, ',', '.') ?> (<?= htmlspecialchars($priceTier, ENT_QUOTES, 'UTF-8') ?>)
        + PPN 11% = Rp <?= number_format($sampleWithTax, 0, ',', '.') ?>.
      </p>
    </header>

    <?php if (!empty($dbError)): ?>
      <div class="alert alert-warn">
        <strong>Koneksi MySQL belum aktif:</strong> <?= htmlspecialchars($dbError, ENT_QUOTES, 'UTF-8') ?>.
        Form tetap bisa diuji, namun penyimpanan ke database butuh MySQL berjalan.
      </div>
    <?php endif; ?>

    <?php if ($flashMessage !== ''): ?>
      <div class="alert <?= $flashStatus === 'ok' ? 'alert-ok' : 'alert-err' ?>">
        <?= htmlspecialchars($flashMessage, ENT_QUOTES, 'UTF-8') ?>
      </div>
    <?php endif; ?>

    <section class="card">
      <h2>Tambah Produk Baru</h2>
      <form action="process_product.php" method="POST" class="form-grid" novalidate>
        <label class="field">
          <span>Nama Produk *</span>
          <input type="text" name="nama_produk" placeholder="Contoh: Mechanical Keyboard 65%" required />
        </label>

        <label class="field">
          <span>Harga (IDR) *</span>
          <input type="number" name="harga" min="1" step="1" placeholder="Contoh: 550000" required />
        </label>

        <label class="field">
          <span>Stok Awal</span>
          <input type="number" name="stok" min="0" step="1" value="10" />
        </label>

        <label class="field full">
          <span>Deskripsi *</span>
          <textarea name="deskripsi" rows="3" placeholder="Deskripsikan produk secara singkat..." required></textarea>
        </label>

        <div class="actions full">
          <button type="submit">Simpan ke Database</button>
        </div>
      </form>
    </section>

    <section class="card">
      <h2>Daftar Produk di Database (<?= count($products) ?>)</h2>
      <?php if (count($products) === 0): ?>
        <p class="muted">Belum ada data produk yang tampil (atau koneksi MySQL belum aktif).</p>
      <?php else: ?>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Deskripsi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($products as $row): ?>
                <tr>
                  <td><?= (int) $row['id'] ?></td>
                  <td><?= htmlspecialchars((string) $row['nama_produk'], ENT_QUOTES, 'UTF-8') ?></td>
                  <td>Rp <?= number_format((int) $row['harga'], 0, ',', '.') ?></td>
                  <td><?= (int) $row['stok'] ?></td>
                  <td><?= htmlspecialchars((string) $row['deskripsi'], ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>
  </main>
</body>
</html>
