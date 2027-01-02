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
      <li><a href="{{ route('products.catalog') }}">Daftar Produk</a></li>
      <li><a href="{{ route('cart.index') }}">Halaman Keranjang</a></li>
      <li><a href="{{ route('checkout.create') }}">Checkout</a></li>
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