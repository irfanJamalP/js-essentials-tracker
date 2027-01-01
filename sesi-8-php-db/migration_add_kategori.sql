-- Migrasi Sesi 8: tambah kolom kategori ke tabel products (aman dijalankan ulang)
USE ecommerce_bootcamp;

SET @col_exists := (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = 'ecommerce_bootcamp'
    AND TABLE_NAME = 'products'
    AND COLUMN_NAME = 'kategori'
);

SET @sql := IF(
  @col_exists = 0,
  'ALTER TABLE products ADD COLUMN kategori VARCHAR(60) NOT NULL DEFAULT ''Aksesoris'' AFTER nama_produk',
  'SELECT 1'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

UPDATE products SET kategori = 'Keyboard' WHERE nama_produk LIKE '%Keyboard%' AND (kategori = '' OR kategori = 'Aksesoris');
UPDATE products SET kategori = 'Mouse' WHERE nama_produk LIKE '%Mouse%' AND (kategori = '' OR kategori = 'Aksesoris');
UPDATE products SET kategori = 'Apparel' WHERE nama_produk LIKE '%Hoodie%' AND (kategori = '' OR kategori = 'Aksesoris');
UPDATE products SET kategori = 'Desk Setup' WHERE nama_produk LIKE '%Desk Mat%' AND (kategori = '' OR kategori = 'Aksesoris');