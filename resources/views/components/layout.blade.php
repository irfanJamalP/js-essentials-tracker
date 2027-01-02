@props([
    'title' => 'NEXUS 3D',
    'narrow' => false,
    'cartCount' => 0,
    'subtitle' => 'Laravel Commerce',
    'backLabel' => null,
    'backRoute' => null,
])
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title }}</title>
  <link rel="stylesheet" href="{{ asset('css/app-3d.css') }}">
</head>
<body>
  <div class="orb orb-a" aria-hidden="true"></div>
  <div class="orb orb-b" aria-hidden="true"></div>

  <main class="page {{ $narrow ? 'narrow' : '' }}">
    <x-navbar
      :cart-count="$cartCount"
      :subtitle="$subtitle"
      :back-label="$backLabel"
      :back-route="$backRoute"
    />

    {{ $slot }}

    <x-footer />
  </main>

  {{ $scripts ?? '' }}
</body>
</html>