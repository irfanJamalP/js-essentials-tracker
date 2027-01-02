@props([
    'cartCount' => 0,
    'subtitle' => 'Laravel Commerce',
    'backLabel' => null,
    'backRoute' => null,
])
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
      <span class="brand-tag">{{ $subtitle }}</span>
    </span>
  </a>

  @if ($backLabel && $backRoute)
    <nav class="nav-menu" aria-label="Navigasi halaman">
      <a class="nav-item" href="{{ route('products.catalog') }}">/products</a>
      <a class="nav-item" href="{{ route('cart.index') }}">/cart</a>
      <a class="btn-secondary" href="{{ $backRoute }}">{{ $backLabel }}</a>
    </nav>
  @else
    <nav class="nav-menu" aria-label="Navigasi utama">
      <a class="nav-item" href="{{ route('products.catalog') }}">Katalog</a>
      <a class="nav-item" href="#tambah-produk">Tambah Produk</a>
      <a class="nav-item" href="{{ route('cart.index') }}">Keranjang ({{ $cartCount }})</a>
      <a class="nav-item" href="{{ route('checkout.create') }}">Checkout</a>
    </nav>
    <a class="btn-secondary" href="#tambah-produk">+ CTA Produk</a>
  @endif
</header>