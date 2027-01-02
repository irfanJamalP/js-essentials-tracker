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
    <header class="hero-3d" style="grid-template-columns:1fr; padding:1.35rem 1.6rem;">
      <div class="hero-copy">
        <a class="link" href="{{ route('products.index') }}">← Kembali ke Katalog &amp; CRUD</a>
        <h1 style="margin-top:.55rem;">Edit Produk #{{ $product->id }}</h1>
      </div>
    </header>

    @if ($errors->any())
      <div class="alert alert-err">{{ $errors->first() }}</div>
    @endif

    <section class="card">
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
  </main>
</body>
</html>