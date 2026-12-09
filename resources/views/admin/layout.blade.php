<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>@yield('title', 'Admin') · Giant Anugerah</title>
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
<script src="{{ asset('js/admin.js') }}" defer></script>
</head>
<body>
@auth
<header class="bar">
  <a class="brand" href="{{ route('admin.dashboard') }}">Giant Anugerah <span>Admin</span></a>
  <nav>
    @foreach ([
      'dashboard' => 'Ringkasan', 'inquiries.index' => 'Permintaan', 'slides.index' => 'Slide beranda',
      'brands.index' => 'Brand', 'products.index' => 'Produk', 'services.index' => 'Layanan',
      'articles.index' => 'Artikel', 'clients.index' => 'Klien', 'settings' => 'Pengaturan', 'account' => 'Akun',
    ] as $r => $l)
      <a href="{{ route('admin.'.$r) }}" @class(['on' => request()->routeIs('admin.'.$r) || request()->routeIs('admin.'.explode('.', $r)[0].'.*')])>{{ $l }}</a>
    @endforeach
  </nav>
  <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="btn ghost">Keluar</button></form>
</header>
@endauth
<main class="wrap">
  @if (session('ok'))<div class="flash ok" role="status">{{ session('ok') }}</div>@endif
  @if ($errors->any())<div class="flash err" role="alert"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
  @yield('content')
</main>
</body>
</html>
