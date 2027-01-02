<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-Commerce Laravel 3D</title>
  <link rel="stylesheet" href="{{ asset('css/app-3d.css') }}">
</head>
<body>
  <div class="orb orb-a" aria-hidden="true"></div>
  <div class="orb orb-b" aria-hidden="true"></div>

  <main class="page">
    <header class="topbar">
      <a class="brand" href="{{ route('products.index') }}">
        <span class="brand-logo" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
            <path d="M12 2.5 20.5 7.2v9.6L12 21.5 3.5 16.8V7.2L12 2.5Z" stroke="#061021" stroke-width="2.2" fill="#f8fafc" fill-opacity="0.9"/>
            <path d="M12 12 20.5 7.2M12 12v9.5M12 12 3.5 7.2" stroke="#061021" stroke-width="1.8"/>
          </svg>
        </span>
        <span>
          <span class="brand-name">NEXUS 3D</span>
          <span class="brand-tag">Laravel Commerce</span>
        </span>
      </a>

      <nav class="nav-menu" aria-label="Navigasi utama">
        <a class="nav-item" href="#katalog">Katalog</a>
        <a class="nav-item" href="#tambah-produk">Tambah Produk</a>
        <a class="nav-item" href="{{ route('products.catalog') }}">Products</a>
        <a class="nav-item" href="{{ route('cart.index') }}">Cart ({{ $cartCount }})</a>
        <a class="nav-item" href="{{ route('checkout.create') }}">Checkout</a>
      </nav>

      <a class="btn-secondary" href="#tambah-produk">+ CTA Produk</a>
    </header>

    <section class="hero-3d">
      <div class="hero-copy">
        <span class="badge">3D Commerce • Laravel 12 + MySQL + Cart</span>
        <h1>E-Commerce Catalog &amp; CRUD</h1>
        <p>Satu proyek Laravel terpadu dengan kartu 3D interaktif, upload gambar, filter kategori, dan keranjang belanja sesi.</p>
        <div class="cta-group">
          <a class="btn-secondary" href="#katalog">Jelajahi Katalog</a>
          <a class="btn-secondary" href="#tambah-produk">Upload Produk Baru</a>
        </div>
      </div>
      <div class="hero-stage" aria-hidden="true">
        <div class="holo-card">
          <div class="holo-label">Active Catalog</div>
          <div class="holo-metric">{{ $products->count() }} Items</div>
          <p class="holo-sub">Cart total: Rp {{ number_format($cartTotal, 0, ',', '.') }}</p>
        </div>
      </div>
    </section>

    @if (session('status'))
      <div class="alert alert-ok">{{ session('status') }}</div>
    @endif
    @if (session('error'))
      <div class="alert alert-err">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
      <div class="alert alert-err">{{ $errors->first() }}</div>
    @endif

    <section class="layout">
      <div class="main-col">
        <section id="tambah-produk" class="card">
          <h2>Create — Tambah Produk Baru</h2>
          <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="form-grid">
            @csrf
            <label class="field">
              <span>Nama Produk *</span>
              <input type="text" name="nama_produk" placeholder="Contoh: Keycap PBT Set" value="{{ old('nama_produk') }}" required>
            </label>
            <label class="field">
              <span>Kategori *</span>
              <input type="text" name="kategori" placeholder="Contoh: Keyboard" value="{{ old('kategori', 'Aksesoris') }}" required>
            </label>
            <label class="field">
              <span>Harga Produk (IDR) *</span>
              <input type="number" name="harga" min="1" placeholder="Contoh: 290000" value="{{ old('harga') }}" required>
            </label>
            <label class="field">
              <span>Stok Awal *</span>
              <input type="number" name="stok" min="0" value="{{ old('stok', 10) }}" required>
            </label>
            <label class="field full">
              <span>Deskripsi Produk *</span>
              <textarea name="deskripsi" rows="2" placeholder="Deskripsi singkat produk..." required>{{ old('deskripsi') }}</textarea>
            </label>
            <label class="field full">
              <span>Upload Gambar (opsional, JPG/PNG/WEBP max 2MB)</span>
              <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp">
            </label>
            <div class="actions full">
              <button type="submit">Simpan Produk</button>
            </div>
          </form>
        </section>

        <section id="katalog" class="card">
          <div class="quick-bar">
            <input id="quickSearch" class="quick-search" type="search" placeholder="Quick search nama atau deskripsi..." aria-label="Quick search produk">
            <div class="quick-pills">
              @foreach ($categories as $cat)
                <a class="pill {{ $selectedCategory === $cat ? 'active' : '' }}" href="{{ route('products.index', $cat === 'Semua' ? [] : ['kategori' => $cat]) }}">
                  {{ $cat }}
                </a>
              @endforeach
            </div>
</div>

          <div class="toolbar">
            <h2>Read &amp; Filter — Daftar Produk ({{ $products->count() }})</h2>
            <form method="GET" action="{{ route('products.index') }}" class="filter-form">
              <select name="kategori">
                @foreach ($categories as $cat)
                  <option value="{{ $cat }}" @selected($selectedCategory === $cat)>{{ $cat }}</option>
                @endforeach
              </select>
              <button type="submit">Filter</button>
            </form>
          </div>

          <div class="grid">
            @foreach ($products as $product)
              <article class="product-card" data-search="{{ strtolower($product->nama_produk . ' ' . $product->kategori . ' ' . $product->deskripsi) }}">
                @if ($product->gambar)
                  <img class="thumb" src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_produk }}">
                @else
                  @php
                    $initials = strtoupper(mb_substr(trim($product->nama_produk), 0, 2));
                  @endphp
                  <div class="thumb-placeholder" aria-hidden="true">{{ $initials }}</div>
                @endif

                <div class="row-between">
                  <span class="tag">{{ $product->kategori }}</span>
                  <span class="muted">Stok: {{ $product->stok }}</span>
                </div>

                <h3>{{ $product->nama_produk }}</h3>
                <p class="desc">{{ $product->deskripsi }}</p>
                <div class="price">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>

                <div class="card-actions">
                  <form action="{{ route('cart.add', $product) }}" method="POST">
                    @csrf
                    <button type="submit" @disabled($product->stok <= 0)>+ Keranjang</button>
                  </form>
                  <a class="btn-secondary" href="{{ route('products.edit', $product) }}">Edit</a>
                  <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger">Hapus</button>
                  </form>
                </div>
              </article>
            @endforeach
          </div>
          <div class="pagination-wrap" style="margin-top:1.25rem;">
            {{ $products->links() }}
          </div>
</section>
      </div>

      <aside id="keranjang" class="card cart-col">
        <h2>Keranjang Belanja ({{ $cartCount }})</h2>
        @forelse ($cart as $item)
          <div class="cart-item">
            <div>
              <strong>{{ $item['nama'] }}</strong>
              <div class="muted">Rp {{ number_format($item['harga'], 0, ',', '.') }}</div>
            </div>
            <div class="cart-controls">
              <form action="{{ route('cart.update', $item['id']) }}" method="POST" class="inline">
                @csrf
                @method('PATCH')
                <input type="number" name="qty" min="0" value="{{ $item['qty'] }}" class="qty-input">
                <button type="submit" class="btn-secondary">Update</button>
              </form>
              <form action="{{ route('cart.remove', $item['id']) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger">x</button>
              </form>
            </div>
          </div>
        @empty
          <p class="muted">Keranjang masih kosong.</p>
        @endforelse

        @if (!empty($cart))
          <div class="cart-total">
            <span>Total</span>
            <strong>Rp {{ number_format($cartTotal, 0, ',', '.') }}</strong>
          </div>
          <form action="{{ route('cart.clear') }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-secondary full-btn">Kosongkan Keranjang</button>
          </form>
          <a class="full-btn" style="display:flex;text-align:center;justify-content:center;padding:.65rem .95rem;border-radius:12px;background:linear-gradient(135deg,#38bdf8,#6366f1);color:#061021;font-weight:800;text-decoration:none;" href="{{ route('checkout.create') }}">Lanjut ke Checkout</a>
        @endif
      </aside>
    </section>

    <footer class="footer-3d">
      <div>
        <div class="brand" style="margin-bottom:.5rem;">
          <span class="brand-logo" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
              <path d="M12 2.5 20.5 7.2v9.6L12 21.5 3.5 16.8V7.2L12 2.5Z" stroke="#061021" stroke-width="2.2" fill="#f8fafc"/>
            </svg>
          </span>
          <span class="brand-name">NEXUS 3D</span>
        </div>
        <p class="muted">Proyek e-commerce terpadu berbasis Laravel 12 &amp; MariaDB (<code>ecommerce_bootcamp</code>).</p>
      </div>
      <div>
        <h3>Navigasi</h3>
        <ul class="footer-links">
          <li><a href="#katalog">Katalog Produk</a></li>
          <li><a href="#tambah-produk">Tambah Produk</a></li>
          <li><a href="#keranjang">Keranjang Belanja</a></li>
        </ul>
      </div>
      <div>
        <h3>Repository</h3>
        <ul class="footer-links">
          <li><a href="https://github.com/irfanJamalP/ecommerce" target="_blank" rel="noreferrer">irfanJamalP/ecommerce</a></li>
          <li><a href="https://github.com/irfanJamalP/bottcamp" target="_blank" rel="noreferrer">irfanJamalP/bottcamp (Arsip)</a></li>
        </ul>
      </div>
    </footer>
  </main>

  <script src="{{ asset('js/3d-tilt.js') }}" defer></script>
  <script>
    (() => {
      const input = document.getElementById('quickSearch');
      if (!input) return;
      input.addEventListener('input', () => {
        const q = input.value.trim().toLowerCase();
        document.querySelectorAll('.product-card').forEach((card) => {
          const hay = card.dataset.search || '';
          card.style.display = (!q || hay.includes(q)) ? '' : 'none';
        });
      });
    })();
  </script>
</body>
</html>