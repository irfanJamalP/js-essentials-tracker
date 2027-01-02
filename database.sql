CREATE DATABASE IF NOT EXISTS ecommerce_bootcamp
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE ecommerce_bootcamp;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_produk VARCHAR(160) NOT NULL,
  kategori VARCHAR(60) NOT NULL DEFAULT 'Aksesoris',
  harga INT UNSIGNED NOT NULL,
  deskripsi TEXT NOT NULL,
  gambar VARCHAR(255) NULL DEFAULT NULL,
  stok INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
  order_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  product_id INT UNSIGNED NOT NULL,
  quantity INT UNSIGNED NOT NULL DEFAULT 1,
  total INT UNSIGNED NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_orders_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
);

INSERT IGNORE INTO users (id, nama, email, password) VALUES
  (1, 'Irfan Jamal Passalowongi', 'irfan@example.com', '$2y$10$examplehashseeduser1'),
  (2, 'Rina Pratama', 'rina@example.com', '$2y$10$examplehashseeduser2');

INSERT INTO products (nama_produk, kategori, harga, deskripsi, stok)
SELECT * FROM (
  SELECT 'Mechanical Keyboard 75%', 'Keyboard', 650000, 'Keyboard wireless hot-swap dengan switch tactile nyaman untuk coding.', 15
  UNION ALL SELECT 'Wireless Mouse Ergonomic', 'Mouse', 320000, 'Mouse ringan dual-mode dengan sensor presisi tinggi.', 25
  UNION ALL SELECT 'Hoodie Developer Heavyweight', 'Apparel', 245000, 'Bahan katun fleece tebal yang hangat untuk sesi kerja malam.', 18
  UNION ALL SELECT 'Desk Mat Minimalist XL', 'Desk Setup', 135000, 'Alas meja anti-slip tahan air untuk keyboard dan mouse.', 40
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM products LIMIT 1);

INSERT IGNORE INTO orders (order_id, user_id, product_id, quantity, total) VALUES
  (1, 1, 1, 1, 650000),
  (2, 2, 4, 2, 270000);