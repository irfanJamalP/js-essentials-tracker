-- Modul 7 - Sesi 6: CRUD Data Produk (Create, Read, Update, Delete)
USE ecommerce_bootcamp;

-- 1. CREATE (Menambah produk baru)
INSERT INTO products (nama_produk, harga, deskripsi, stok)
VALUES ('Tumbler Insulated 600ml', 165000, 'Menjaga suhu kopi atau air tetap stabil.', 30);

-- 2. READ (Membaca semua produk / filter / urutan)
SELECT id, nama_produk, harga, deskripsi, stok
FROM products
ORDER BY id DESC;

-- Contoh JOIN relasi orders + users + products
SELECT
  o.order_id,
  u.nama AS pembeli,
  p.nama_produk,
  o.quantity,
  o.total
FROM orders o
JOIN users u ON o.user_id = u.id
JOIN products p ON o.product_id = p.id;

-- 3. UPDATE (Mengubah harga & stok produk)
UPDATE products
SET harga = 625000, stok = stok - 1
WHERE id = 1;

-- 4. DELETE (Menghapus produk berdasarkan id)
DELETE FROM products
WHERE id = 5;
