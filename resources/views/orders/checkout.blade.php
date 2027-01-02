<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout — NEXUS 3D</title>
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
          <span class="brand-tag">Checkout &amp; Orders</span>
        </span>
      </a>
      <nav class="nav-menu">
        <a class="nav-item" href="{{ route('products.catalog') }}">/products</a>
        <a class="nav-item" href="{{ route('cart.index') }}">/cart</a>
        <a class="btn-secondary" href="{{ route('products.index') }}">← Katalog</a>
      </nav>
    </header>

    @if (session('status'))
      <div class="alert alert-ok">{{ session('status') }}</div>
    @endif
    @if (session('error'))
      <div class="alert alert-err">{{ session('error') }}</div>
    @endif

    <section class="card">
      <h2>Ringkasan Keranjang ({{ $cartCount }} item)</h2>
      @if (empty($cart))
        <p class="muted">Keranjang kosong. <a class="link" href="{{ route('products.catalog') }}">Kembali pilih produk</a>.</p>
      @else
        <ul class="cart-list">
          @foreach ($cart as $item)
            <li class="cart-item">
              <div class="row-between">
                <strong>{{ $item['nama'] }} × {{ $item['qty'] }}</strong>
                <span>Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}</span>
              </div>
            </li>
          @endforeach
        </ul>
        <div class="cart-total">
          <span>Total Pembayaran</span>
          <strong>Rp {{ number_format($cartTotal, 0, ',', '.') }}</strong>
        </div>
        <form action="{{ route('checkout.store') }}" method="POST" class="form-grid">
          @csrf
          <label class="field full">
            <span>Email Akun Pemesan (opsional)</span>
            <input type="email" name="customer_email" placeholder="irfan@example.com">
          </label>
          <div class="actions full">
            <button type="submit">Proses Checkout</button>
          </div>
        </form>
      @endif
    </section>

    <section class="card">
      <h2>Riwayat Orders Terbaru</h2>
      @forelse ($orders as $order)
        <div class="cart-item">
          <div class="row-between">
            <strong>#{{ $order->order_id }} — {{ $order->product?->nama_produk ?? 'Produk' }}</strong>
            <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
          </div>
          <small class="muted">Qty: {{ $order->quantity }} • User: {{ $order->user?->email ?? '-' }}</small>
        </div>
      @empty
        <p class="muted">Belum ada pesanan.</p>
      @endforelse
    </section>
  </main>
</body>
</html>