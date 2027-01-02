<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-Commerce Laravel — Terpadu</title>
  <style>
    body { margin: 0; font-family: system-ui, sans-serif; background: #070b16; color: #f8fafc; }
    .wrap { width: min(1240px, 94%); margin: 2rem auto 4rem; display: grid; gap: 1.25rem; }
    .layout { display: grid; grid-template-columns: 1fr 320px; gap: 1.25rem; align-items: start; }
    .card { background: #111930; border: 1px solid rgba(148,163,184,.22); border-radius: 18px; padding: 1.25rem; }
    .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 1rem; }
    .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap: .8rem; }
    .full { grid-column: 1 / -1; }
    input, textarea, select { width: 100%; padding: .6rem .75rem; border-radius: 10px; border: 1px solid rgba(148,163,184,.25); background: #090f1f; color: #f8fafc; }
    button, .btn { display: inline-flex; align-items: center; justify-content: center; padding: .55rem .85rem; border-radius: 10px; border: 0; background: #38bdf8; color: #061021; font-weight: 700; text-decoration: none; cursor: pointer; }
    .btn-muted { background: #1e2945; color: #f8fafc; }
    .btn-danger { background: rgba(239,68,68,.22); color: #fecaca; }
    .thumb { width: 100%; height: 145px; object-fit: cover; border-radius: 10px; }
    .alert { padding: .8rem 1rem; border-radius: 12px; background: rgba(16,185,129,.16); border: 1px solid rgba(16,185,129,.45); }
    .alert-err { background: rgba(239,68,68,.16); border-color: rgba(239,68,68,.45); }
    .actions { display: flex; flex-wrap: wrap; gap: .45rem; margin-top: .6rem; }
    @media (max-width: 960px) { .layout, .form-grid { grid-template-columns: 1fr; } }
  </style>
</head>
<body>
  <main class="wrap">
    <header class="card">
      <h1>E-Commerce Laravel (Terpadu)</h1>
      <p>Satu proyek Laravel: CRUD Produk, Upload Gambar, Filter Kategori, &amp; Session Cart.</p>
    </header>

    @if (session('status'))
      <div class="alert">{{ session('status') }}</div>
    @endif
    @if (session('error'))
      <div class="alert alert-err">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
      <div class="alert alert-err">{{ $errors->first() }}</div>
    @endif

    <div class="layout">
      <div style="display:grid; gap:1.25rem;">
        <section class="card">
          <h2>Tambah Produk</h2>
          <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="form-grid">
            @csrf
            <input type="text" name="nama_produk" placeholder="Nama produk" value="{{ old('nama_produk') }}" required>
            <input type="text" name="kategori" placeholder="Kategori" value="{{ old('kategori', 'Aksesoris') }}" required>
            <input type="number" name="harga" min="1" placeholder="Harga (IDR)" value="{{ old('harga') }}" required>
            <input type="number" name="stok" min="0" placeholder="Stok" value="{{ old('stok', 10) }}" required>
            <textarea name="deskripsi" rows="2" class="full" placeholder="Deskripsi produk" required>{{ old('deskripsi') }}</textarea>
            <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp" class="full">
            <div class="full"><button type="submit">Simpan Produk</button></div>
          </form>
        </section>

        <section class="card">
          <form method="GET" action="{{ route('products.index') }}" style="display:flex; gap:.5rem; margin-bottom:1rem;">
            <select name="kategori" style="max-width:220px;">
              @foreach ($categories as $cat)
                <option value="{{ $cat }}" @selected($selectedCategory === $cat)>{{ $cat }}</option>
              @endforeach
            </select>
            <button type="submit">Filter</button>
          </form>

          <div class="grid">
            @foreach ($products as $product)
              <article class="card" style="padding:1rem;">
                @if ($product->gambar)
                  <img class="thumb" src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_produk }}">
                @endif
                <small style="color:#7dd3fc;">{{ $product->kategori }} • Stok {{ $product->stok }}</small>
                <h3 style="margin:.35rem 0;">{{ $product->nama_produk }}</h3>
                <p style="color:#94a3b8; font-size:.9rem;">{{ $product->deskripsi }}</p>
                <strong>Rp {{ number_format($product->harga, 0, ',', '.') }}</strong>

                <div class="actions">
                  <form action="{{ route('cart.add', $product) }}" method="POST">
                    @csrf
                    <button type="submit" @disabled($product->stok <= 0)>+ Keranjang</button>
                  </form>
                  <a class="btn btn-muted" href="{{ route('products.edit', $product) }}">Edit</a>
                  <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger">Hapus</button>
                  </form>
                </div>
              </article>
            @endforeach
          </div>
        </section>
      </div>

      <aside class="card">
        <h2>Keranjang ({{ $cartCount }})</h2>
        @forelse ($cart as $item)
          <div style="border-bottom:1px solid rgba(148,163,184,.2); padding:.6rem 0;">
            <strong>{{ $item['nama'] }}</strong>
            <div style="color:#94a3b8; font-size:.85rem;">Rp {{ number_format($item['harga'], 0, ',', '.') }}</div>
            <div class="actions">
              <form action="{{ route('cart.update', $item['id']) }}" method="POST" style="display:flex; gap:.35rem;">
                @csrf
                @method('PATCH')
                <input type="number" name="qty" min="0" value="{{ $item['qty'] }}" style="width:68px;">
                <button type="submit" class="btn-muted">Update</button>
              </form>
              <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger">x</button>
              </form>
            </div>
          </div>
        @empty
          <p style="color:#94a3b8;">Keranjang masih kosong.</p>
        @endforelse

        @if (!empty($cart))
          <div style="display:flex; justify-content:space-between; margin-top:.9rem; font-weight:700;">
            <span>Total</span>
            <span>Rp {{ number_format($cartTotal, 0, ',', '.') }}</span>
          </div>
          <form action="{{ route('cart.clear') }}" method="POST" style="margin-top:.65rem;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-muted" style="width:100%;">Kosongkan Keranjang</button>
          </form>
        @endif
      </aside>
    </div>
  </main>
</body>
</html>