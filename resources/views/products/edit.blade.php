<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Produk — Laravel 3D</title>
  <link rel="stylesheet" href="{{ asset('css/app-3d.css') }}">
</head>
<body>
  <div class="orb orb-a" aria-hidden="true"></div>
  <div class="orb orb-b" aria-hidden="true"></div>

  <main class="page narrow">
    <header class="topbar">
      <a class="brand" href="{{ route('products.index') }}">
        <span class="brand-logo" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
            <path d="M12 2.5 20.5 7.2v9.6L12 21.5 3.5 16.8V7.2L12 2.5Z" stroke="#061021" stroke-width="2.2" fill="#f8fafc"/>
          </svg>
        </span>
        <span>
          <span class="brand-name">NEXUS 3D</span>
          <span class="brand-tag">Edit Produk</span>
        </span>
      </a>
      <a class="btn-secondary" href="{{ route('products.index') }}">← Kembali ke Katalog</a>
    </header>

    @if ($errors->any())
      <div class="alert alert-err">{{ $errors->first() }}</div>
    @endif

    <section class="card">
      <h1 style="font-size:1.75rem; margin-top:0;">Edit Produk #{{ $product->id }}</h1>
      <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" class="form-grid">
        @csrf
        @method('PUT')
        <label class="field">
          <span>Nama Produk *</span>
          <input type="text" name="nama_produk" value="{{ old('nama_produk', $product->nama_produk) }}" required>
        </label>
        <label class="field">
          <span>Kategori *</span>
          <input type="text" name="kategori" value="{{ old('kategori', $product->kategori) }}" required>
        </label>
        <label class="field">
          <span>Harga (IDR) *</span>
          <input type="number" name="harga" min="1" value="{{ old('harga', $product->harga) }}" required>
        </label>
        <label class="field">
          <span>Stok *</span>
          <input type="number" name="stok" min="0" value="{{ old('stok', $product->stok) }}" required>
        </label>
        <label class="field full">
          <span>Deskripsi *</span>
          <textarea name="deskripsi" rows="3" required>{{ old('deskripsi', $product->deskripsi) }}</textarea>
        </label>
        <label class="field full">
          <span>Ganti Gambar (opsional, JPG/PNG/WEBP max 2MB)</span>
          <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp">
        </label>
        <div class="actions full">
          <button type="submit">Simpan Perubahan</button>
        </div>
      </form>
    </section>

    <footer class="footer-3d">
      <div><strong>NEXUS 3D</strong> — Laravel 12 E-Commerce</div>
      <div><a href="{{ route('products.index') }}">Katalog</a></div>
      <div><a href="https://github.com/irfanJamalP/ecommerce" target="_blank" rel="noreferrer">GitHub Repo</a></div>
    </footer>
  </main>
</body>
</html>