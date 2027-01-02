<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Produk — Laravel</title>
  <style>
    body { margin: 0; font-family: system-ui, sans-serif; background: #070b16; color: #f8fafc; }
    .wrap { width: min(720px, 94%); margin: 2rem auto 4rem; }
    .card { background: #111930; border: 1px solid rgba(148,163,184,.22); border-radius: 18px; padding: 1.4rem; }
    .grid { display: grid; gap: .8rem; }
    input, textarea { width: 100%; padding: .6rem .75rem; border-radius: 10px; border: 1px solid rgba(148,163,184,.25); background: #090f1f; color: #f8fafc; }
    button, a { display: inline-flex; padding: .6rem .9rem; border-radius: 10px; border: 0; background: #38bdf8; color: #061021; font-weight: 700; text-decoration: none; }
  </style>
</head>
<body>
  <main class="wrap">
    <a href="{{ route('products.index') }}" style="margin-bottom:1rem;">← Kembali</a>
    <section class="card">
      <h1>Edit Produk #{{ $product->id }}</h1>
      <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" class="grid">
        @csrf
        @method('PUT')
        <input type="text" name="nama_produk" value="{{ old('nama_produk', $product->nama_produk) }}" required>
        <input type="text" name="kategori" value="{{ old('kategori', $product->kategori) }}" required>
        <input type="number" name="harga" min="1" value="{{ old('harga', $product->harga) }}" required>
        <input type="number" name="stok" min="0" value="{{ old('stok', $product->stok) }}" required>
        <textarea name="deskripsi" rows="3" required>{{ old('deskripsi', $product->deskripsi) }}</textarea>
        <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp">
        <button type="submit">Simpan Perubahan</button>
      </form>
    </section>
  </main>
</body>
</html>