<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tentang — NEXUS 3D</title>
  <link rel="stylesheet" href="{{ asset('css/app-3d.css') }}">
</head>
<body>
  <main class="page narrow">
    <header class="topbar">
      <a class="brand" href="{{ route('pages.home') }}"><span class="brand-name">NEXUS 3D</span></a>
      <a class="btn-secondary" href="{{ route('products.index') }}">Katalog Produk</a>
    </header>
    <section class="card">
      <h1>Tentang Proyek</h1>
      <p class="muted">Aplikasi e-commerce berbasis Laravel 12 dengan pemisahan controller untuk halaman (<code>PageController</code>), produk (<code>ProductController</code>), keranjang (<code>CartController</code>), dan pesanan (<code>OrderController</code>).</p>
    </section>
  </main>
</body>
</html>