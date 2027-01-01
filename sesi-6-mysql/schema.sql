-- Modul 7 - Sesi 6: E-Commerce MySQL Schema
CREATE DATABASE IF NOT EXISTS ecommerce_bootcamp
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE ecommerce_bootcamp;

-- a. Tabel products
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_produk VARCHAR(150) NOT NULL,
  harga INT NOT NULL CHECK (harga >= 0),
  deskripsi TEXT,
  stok INT NOT NULL DEFAULT 0 CHECK (stok >= 0),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- b. Tabel users
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- c. Tabel orders
CREATE TABLE IF NOT EXISTS orders (
  order_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL CHECK (quantity > 0),
  total INT NOT NULL CHECK (total >= 0),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_orders_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_orders_product
    FOREIGN KEY (product_id) REFERENCES products(id)
    ON DELETE RESTRICT ON UPDATE CASCADE
);

-- Seed data awal (selaras dengan katalog produk Sesi 5.5)
INSERT INTO products (nama_produk, harga, deskripsi, stok) VALUES
  ('Mechanical Keyboard 75%', 650000, 'Keyboard wireless hot-swap dengan switch tactile nyaman untuk coding.', 15),
  ('Wireless Mouse Ergonomic', 320000, 'Mouse ringan dual-mode dengan sensor presisi tinggi.', 25),
  ('Hoodie Developer Heavyweight', 245000, 'Bahan katun fleece tebal yang hangat untuk sesi kerja malam.', 18),
  ('Desk Mat Minimalist XL', 135000, 'Alas meja anti-slip tahan air untuk keyboard dan mouse.', 40);

INSERT INTO users (nama, email, password) VALUES
  ('Irfan Jamal Passalowongi', 'irfan.dev@example.com', 'hashed_demo_password_1'),
  ('Rina Pratama', 'rina.pratama@example.com', 'hashed_demo_password_2');

INSERT INTO orders (user_id, product_id, quantity, total) VALUES
  (1, 1, 1, 650000),
  (2, 4, 2, 270000);
