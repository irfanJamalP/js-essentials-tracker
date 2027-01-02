-- Migrasi opsional: tambah kolom gambar ke tabel products
USE ecommerce_bootcamp;

SET @col_exists := (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = 'ecommerce_bootcamp'
    AND TABLE_NAME = 'products'
    AND COLUMN_NAME = 'gambar'
);

SET @sql := IF(
  @col_exists = 0,
  'ALTER TABLE products ADD COLUMN gambar VARCHAR(255) NULL DEFAULT NULL AFTER deskripsi',
  'SELECT 1'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;