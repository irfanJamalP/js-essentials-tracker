<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

$selectedCategory = trim((string) ($_GET['kategori'] ?? 'Semua'));
$categories = ['Semua'];
$products = [];
$hasCategoryColumn = false;

if ($pdo instanceof PDO) {
    try {
        $colStmt = $pdo->query("SHOW COLUMNS FROM products LIKE 'kategori'");
        $hasCategoryColumn = (bool) $colStmt->fetch();

        if ($hasCategoryColumn) {
            $catStmt = $pdo->query(
                "SELECT DISTINCT kategori FROM products WHERE kategori IS NOT NULL AND kategori <> '' ORDER BY kategori ASC"
            );
            foreach ($catStmt->fetchAll() as $catRow) {
                $categories[] = (string) $catRow['kategori'];
            }

            if ($selectedCategory !== '' && $selectedCategory !== 'Semua') {
                $stmt = $pdo->prepare(
                    'SELECT id, nama_produk, kategori, harga, deskripsi, stok FROM products WHERE kategori = :kategori ORDER BY id DESC'
                );
                $stmt->execute([':kategori' => $selectedCategory]);
            } else {
                $selectedCategory = 'Semua';
                $stmt = $pdo->query(
                    'SELECT id, nama_produk, kategori, harga, deskripsi, stok FROM products ORDER BY id DESC'
                );
            }
        } else {
            $selectedCategory = 'Semua';
            $stmt = $pdo->query(
                'SELECT id, nama_produk, harga, deskripsi, stok FROM products ORDER BY id DESC'
            );
        }

        $rows = $stmt->fetchAll();
        foreach ($rows as $row) {
            if (!array_key_exists('kategori', $row) || (string) $row['kategori'] === '') {
                $row['kategori'] = 'Umum';
            }
            $products[] = $row;
        }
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
  <title>Katalog E-Commerce PHP + MySQL — Sesi 8</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <main class="page">
    <header class="header">
      <div class="nav-links">
        <a href="../index.html">Sesi 5.5 (JS)</a>
        <a href="../sesi-6-mysql/schema.sql">Sesi 6 (SQL)</a>
        <a href="../sesi-7-php/index.php">Sesi 7 (Form Input)</a>
      </div>
      <span class="badge">PHP Database Integration</span>
      <h1>Katalog Produk dari MySQL</h1>
      <p>
        Data diambil langsung dari tabel <code>products</code> pada database <code>ecommerce_bootcamp</code>
        dengan looping PHP dan filter <code>WHERE kategori</code>.
      </p>
    </header>

    <?php if ($dbError !== null): ?>
      <div class="alert alert-warn">
        <strong>Koneksi MySQL bermasalah:</strong> <?= htmlspecialchars($dbError, ENT_QUOTES, 'UTF-8') ?>
      </div>
    <?php elseif (!$hasCategoryColumn): ?>
      <div class="alert alert-warn">
        Kolom <code>kategori</code> belum ada di tabel <code>products</code>. Jalankan
        <code>sesi-8-php-db/migration_add_kategori.sql</code> untuk mengaktifkan filter kategori penuh.
      </div>
    <?php endif; ?>

    <section class="toolbar">
      <form method="GET" action="index.php" class="filter-form">
        <label for="kategori">Filter Kategori:</label>
        <select id="kategori" name="kategori">
          <?php foreach ($categories as $category): ?>
            <option value="<?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?>"
              <?= $selectedCategory === $category ? 'selected' : '' ?>>
              <?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?>
            </option>
          <?php endforeach; ?>
        </select>
        <button type="submit">Terapkan</button>
        <?php if ($selectedCategory !== 'Semua'): ?>
          <a class="reset-link" href="index.php">Reset</a>
        <?php endif; ?>
      </form>
      <span class="count"><?= count($products) ?> produk ditampilkan</span>
    </section>

    <section class="grid">
      <?php if (count($products) === 0): ?>
        <p class="empty">Tidak ada produk yang cocok untuk kategori ini.</p>
      <?php else: ?>
        <?php foreach ($products as $product): ?>
          <article class="card">
            <div class="card-top">
              <span class="tag"><?= htmlspecialchars((string) $product['kategori'], ENT_QUOTES, 'UTF-8') ?></span>
              <span class="stock">Stok: <?= (int) $product['stok'] ?></span>
            </div>
            <h2><?= htmlspecialchars((string) $product['nama_produk'], ENT_QUOTES, 'UTF-8') ?></h2>
            <p class="desc"><?= htmlspecialchars((string) $product['deskripsi'], ENT_QUOTES, 'UTF-8') ?></p>
            <div class="price">Rp <?= number_format((int) $product['harga'], 0, ',', '.') ?></div>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>
  </main>
</body>
</html>