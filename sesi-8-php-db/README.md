# PHP Database Integration

Tahap lanjutan di repository yang sama (`js-essentials-tracker`):
- `db.php`: koneksi PDO ke database `ecommerce_bootcamp`.
- `migration_add_kategori.sql`: migrasi opsional untuk menambahkan kolom `kategori` ke tabel `products`.
- `index.php`: mengambil data produk dari MySQL, render dengan `foreach`, dan filter kategori (`SELECT ... WHERE kategori = :kategori`).
- `styles.css`: styling halaman katalog.