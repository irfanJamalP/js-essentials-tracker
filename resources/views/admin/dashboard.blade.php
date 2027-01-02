<x-layout title="Admin Manage — NEXUS 3D" subtitle="Admin Panel" cart-count="0">
  <section class="card" style="margin-top:1.25rem;">
    <div class="row-between">
      <div>
        <h2>Admin Manage — Ringkasan Sistem</h2>
        <p class="muted">Login sebagai {{ auth()->user()->email }} ({{ auth()->user()->role }})</p>
      </div>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn-danger">Logout</button>
      </form>
    </div>

    <div class="grid" style="margin-top:1rem;">
      <div class="card"><strong>Produk</strong><div class="holo-metric">{{ $stats['products'] }}</div></div>
      <div class="card"><strong>Kategori</strong><div class="holo-metric">{{ $stats['categories'] }}</div></div>
      <div class="card"><strong>Orders</strong><div class="holo-metric">{{ $stats['orders'] }}</div></div>
      <div class="card"><strong>Omzet</strong><div class="holo-metric">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</div></div>
    </div>
  </section>

  <section class="card" style="margin-top:1.25rem;">
    <h2>Kelola Produk</h2>
    @foreach ($products as $product)
      <div class="cart-item">
        <div>
          <strong>{{ $product->nama_produk }}</strong>
          <div class="muted">{{ $product->kategori }} • Stok: {{ $product->stok }} • Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
        </div>
        <div class="card-actions">
          <a class="btn-secondary" href="{{ route('products.edit', $product) }}">Edit</a>
          <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-danger">Hapus</button>
          </form>
        </div>
      </div>
    @endforeach
    <div style="margin-top:1rem;">{{ $products->links() }}</div>
  </section>

  <section class="card" style="margin-top:1.25rem;">
    <h2>Pesanan Terbaru</h2>
    @forelse ($orders as $order)
      <div class="cart-item">
        <strong>#{{ $order->order_id }} — {{ $order->product?->nama_produk ?? 'Produk' }}</strong>
        <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
      </div>
    @empty
      <p class="muted">Belum ada pesanan.</p>
    @endforelse
  </section>
</x-layout>