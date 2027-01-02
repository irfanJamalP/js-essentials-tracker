# Database Integration for E-Commerce (CRUD + Cart)

Melanjutkan `ecommerce_bootcamp` dari Sesi 6, form/validasi Sesi 7, dan koneksi PDO Sesi 8:
- `migration_add_kategori` & `migration_add_gambar.sql`: kolom opsional `kategori` dan `gambar`.
- `index.php`: Create form (termasuk upload gambar opsional), Read + filter kategori, tombol Edit & Delete, serta panel Cart berbasis `$_SESSION`.
- `edit.php`: halaman update produk.
- `actions.php`: pemrosesan CRUD (`INSERT`, `UPDATE`, `DELETE` prepared statements) dan operasi keranjang.