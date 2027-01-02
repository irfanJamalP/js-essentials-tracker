<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../sesi-8-php-db/db.php';

$selectedCategory = trim((string) ($_GET['kategori'] ?? 'Semua'));
$status = $_GET['status'] ?? '';
$message = $_GET['message'] ?? '';

$cart = $_SESSION['cart'] ?? [];
$cartCount = 0;
$cartTotal = 0;
foreach ($cart as $item) {
    $cartCount += (int) ($item['qty'] ?? 0);
    $cartTotal += (int) ($item['harga'] ?? 0) * (int) ($item['qty'] ?? 0);
}

$categories = ['Semua'];
$products = [];
$hasGambarCol = false;
$hasKategoriCol = false;

if ($pdo instanceof PDO) {
    try {
        $hasGambarCol = (bool) $pdo->query("SHOW COLUMNS FROM products LIKE 'gambar'")->fetch();
        $hasKategoriCol = (bool) $pdo->query("SHOW COLUMNS FROM products LIKE 'kategori'")->fetch();

        if ($hasKategoriCol) {
            $catRows = $pdo->query("SELECT DISTINCT kategori FROM products WHERE kategori IS NOT NULL AND kategori <> '' ORDER BY kategori ASC")->fetchAll();
            foreach ($catRows as $r) {
                $categories[] = (string) $r['kategori'];
            }

            if ($selectedCategory !== '' && $selectedCategory !== 'Semua') {
                $stmt = $pdo->prepare('SELECT * FROM products WHERE kategori = :kategori ORDER BY id DESC');
                $stmt->execute([':kategori' => $selectedCategory]);
            } else {
                $selectedCategory = 'Semua';
                $stmt = $pdo->query('SELECT * FROM products ORDER BY id DESC');
            }
        } else {
            $selectedCategory = 'Semua';
            $stmt = $pdo->query('SELECT * FROM products ORDER BY id DESC');
        }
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
  <title>E-Commerce CRUD &amp; Cart — Sesi 9</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <main class="page">
    <header class="header">
      <div class="nav-links">
        <a href="../index.html">Sesi 5.5 (JS)</a>
        <a href="../sesi-6-mysql/schema.sql">Sesi 6 (SQL)</a>
        <a href="../sesi-7-php/index.php">Sesi 7 (Form)</a>
        <a href="../sesi-8-php-db/index.php">Sesi 8 (Katalog)</a>
      </div>
      <span class="badge">Database Integration for E-Commerce</span>
      <h1>CRUD Produk &amp; Keranjang Belanja (PHP + MySQL)</h1>
      <p>Terhubung langsung ke tabel <code>products</code> pada database <code>ecommerce_bootcamp</code>.</p>
    </header>

    <?php if ($dbError !== null): ?>
      <div class="alert alert-err">Koneksi MySQL bermasalah: <?= htmlspecialchars($dbError, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if ($message !== ''): ?>
      <div class="alert <?= $status === 'ok' ? 'alert-ok' : 'alert-err' ?>">
        <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
      </div>
    <?php endif; ?>

    <section class="layout">
      <div class="main-col">
        <section class="card">
          <h2>Create — Tambah Produk Baru</h2>
          <form action="actions.php" method="POST" enctype="multipart/form-data" class="form-grid">
            <input type="hidden" name="action" value="create" />

            <label class="field">
              <span>Nama Produk *</span>
              <input type="text" name="nama_produk" placeholder="Contoh: Keycap PBT Set" required />
            </label>

            <label class="field">
              <span>Kategori</span>
              <input type="text" name="kategori" placeholder="Contoh: Keyboard" value="Aksesoris" />
            </label>

            <label class="field">
              <span>Harga Produk (IDR) *</span>
              <input type="number" name="harga" min="1" placeholder="Contoh: 290000" required />
            </label>

            <label class="field">
              <span>Stok Awal</span>
              <input type="number" name="stok" min="0" value="10" />
            </label>

            <label class="field full">
              <span>Deskripsi Produk *</span>
              <textarea name="deskripsi" rows="2" placeholder="Deskripsi singkat produk..." required></textarea>
            </label>

            <?php if ($hasGambarCol): ?>
              <label class="field full">
                <span>Upload Gambar (opsional, JPG/PNG/WEBP max 2MB)</span>
                <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp" />
              </label>
            <?php endif; ?>

            <div class="actions full">
              <button type="submit">Tambah Produk</button>
            </div>
          </form>
        </section>

        <section class="card">
          <div class="toolbar">
            <h2>Read — Daftar Produk (<?= count($products) ?>)</h2>
            <form method="GET" action="index.php" class="filter-form">
              <select name="kategori">
                <?php foreach ($categories as $cat): ?>
                  <option value="<?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>" <?= $selectedCategory === $cat ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <button type="submit">Filter</button>
            </form>
          </div>

          <div class="grid">
            <?php foreach ($products as $p): ?>
              <?php $pid = (int) $p['id']; ?>
              <article class="product-card">
                <?php if ($hasGambarCol && !empty($p['gambar'])): ?>
                  <img class="thumb" src="<?= htmlspecialchars((string) $p['gambar'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars((string) $p['nama_produk'], ENT_QUOTES, 'UTF-8') ?>" />
                <?php endif; ?>
                <div class="row-between">
                  <span class="tag"><?= htmlspecialchars((string) ($p['kategori'] ?? 'Umum'), ENT_QUOTES, 'UTF-8') ?></span>
                  <span class="muted">Stok: <?= (int) $p['stok'] ?></span>
                </div>
                <h3><?= htmlspecialchars((string) $p['nama_produk'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p class="desc"><?= htmlspecialchars((string) $p['deskripsi'], ENT_QUOTES, 'UTF-8') ?></p>
                <div class="price">Rp <?= number_format((int) $p['harga'], 0, ',', '.') ?></div>

                <div class="card-actions">
                  <form action="actions.php" method="POST">
                    <input type="hidden" name="action" value="cart_add" />
                    <input type="hidden" name="product_id" value="<?= $pid ?>" />
                    <button type="submit" <?= (int) $p['stok'] <= 0 ? 'disabled' : '' ?>>+ Keranjang</button>
                  </form>

                  <a class="btn-secondary" href="edit.php?id=<?= $pid ?>">Edit</a>

                  <form action="actions.php" method="POST" onsubmit="return confirm('Hapus produk ini?');">
                    <input type="hidden" name="action" value="delete" />
                    <input type="hidden" name="id" value="<?= $pid ?>" />
                    <button type="submit" class="btn-danger">Hapus</button>
                  </form>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </section>
      </div>

      <aside class="card cart-col">
        <h2>Keranjang Belanja (<?= $cartCount ?>)</h2>
        <?php if (empty($cart)): ?>
          <p class="muted">Keranjang masih kosong. Klik <strong>+ Keranjang</strong> pada produk.</p>
        <?php else: ?>
          <ul class="cart-list">
            <?php foreach ($cart as $item): ?>
              <li class="cart-item">
                <div>
                  <strong><?= htmlspecialchars((string) $item['nama'], ENT_QUOTES, 'UTF-8') ?></strong>
                  <div class="muted">Rp <?= number_format((int) $item['harga'], 0, ',', '.') ?></div>
                </div>
                <div class="cart-controls">
                  <form action="actions.php" method="POST" class="inline">
                    <input type="hidden" name="action" value="cart_update" />
                    <input type="hidden" name="product_id" value="<?= (int) $item['id'] ?>" />
                    <input type="number" name="qty" min="0" value="<?= (int) $item['qty'] ?>" class="qty-input" />
                    <button type="submit" class="btn-secondary">Update</button>
                  </form>
                  <form action="actions.php" method="POST" class="inline">
                    <input type="hidden" name="action" value="cart_remove" />
                    <input type="hidden" name="product_id" value="<?= (int) $item['id'] ?>" />
                    <button type="submit" class="btn-danger">x</button>
                  </form>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>

          <div class="cart-total">
            <span>Total</span>
            <strong>Rp <?= number_format($cartTotal, 0, ',', '.') ?></strong>
          </div>

          <form action="actions.php" method="POST">
            <input type="hidden" name="action" value="cart_clear" />
            <button type="submit" class="btn-secondary full-btn">Kosongkan Keranjang</button>
          </form>
        <?php endif; ?>
      </aside>
    </section>
  </main>
</body>
</html>