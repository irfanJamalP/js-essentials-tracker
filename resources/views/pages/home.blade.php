<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beranda — NEXUS 3D</title>
  <link rel="stylesheet" href="{{ asset('css/app-3d.css') }}">
</head>
<body>
  <div class="orb orb-a" aria-hidden="true"></div>
  <div class="orb orb-b" aria-hidden="true"></div>

  <main class="page">
    <header class="topbar">
      <a class="brand" href="{{ route('pages.home') }}">
        <span class="brand-logo" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
            <path d="M12 2.5 20.5 7.2v9.6L12 21.5 3.5 16.8V7.2L12 2.5Z" stroke="#061021" stroke-width="2.2" fill="#f8fafc"/>
          </svg>
        </span>
        <span>
          <span class="brand-name">NEXUS 3D</span>
          <span class="brand-tag">Laravel Commerce</span>
        </span>
      </a>
      <nav class="nav-menu">
        <a class="nav-item" href="{{ route('products.index') }}">Products</a>
        <a class="nav-item" href="{{ route('cart.index') }}">Cart ({{ $cartCount }})</a>
        <a class="nav-item" href="{{ route('checkout.create') }}">Checkout</a>
        <a class="nav-item" href="{{ route('pages.about') }}">About</a>
        <a class="nav-item" href="{{ route('pages.contact') }}">Contact</a>
      </nav>
      <a class="btn-secondary" href="{{ route('products.index') }}">Kelola Produk</a>
    </header>

    <section class="hero-3d">
      <div class="hero-copy">
        <span class="badge">PageController + ProductController</span>
        <h1>Selamat Datang di NEXUS 3D</h1>
        <p>Halaman utama dikelola oleh <code>PageController</code>, sedangkan katalog, CRUD, filter, dan keranjang dikelola oleh <code>ProductController</code> &amp; <code>CartController</code>.</p>
        <div class="cta-group">
          <a class="btn-secondary" href="{{ route('products.index') }}">Buka Katalog &amp; CRUD</a>
          <a class="btn-secondary" href="{{ route('checkout.create') }}">Halaman Checkout</a>
        </div>
      </div>
      <div class="hero-stage" aria-hidden="true">
        <div class="holo-card">
          <div class="holo-label">Store Overview</div>
          <div class="holo-metric">{{ $productCount }} Produk</div>
          <p class="holo-sub">{{ $orderCount }} Orders • Cart Rp {{ number_format($cartTotal, 0, ',', '.') }}</p>
        </div>
      </div>
    </section>

    <section class="card">
      <div class="toolbar">
        <h2>Produk Unggulan</h2>
        <a class="link" href="{{ route('products.index') }}">Lihat semua →</a>
      </div>
      <div class="grid">
        @foreach ($featuredProducts as $product)
          <article class="product-card">
            <div class="row-between">
              <span class="tag">{{ $product->kategori }}</span>
              <span class="muted">Stok: {{ $product->stok }}</span>
            </div>
            <h3>{{ $product->nama_produk }}</h3>
            <p class="desc">{{ $product->deskripsi }}</p>
            <div class="price">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
          </article>
        @endforeach
      </div>
    </section>
  </main>
  <script src="{{ asset('js/3d-tilt.js') }}" defer></script>
</body>
</html>