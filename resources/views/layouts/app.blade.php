@php
    $loc = app()->getLocale();
    $pageTitle = trim($__env->yieldContent('title'));
    $fullTitle = $pageTitle !== '' ? $pageTitle.' | Giant Anugerah' : __('site.meta.home_title');
    $desc = trim($__env->yieldContent('description')) ?: __('site.meta.home_desc');
    $canonical = trim($__env->yieldContent('canonical')) ?: url()->current();
    $ogImage = trim($__env->yieldContent('og_image'));
    $isHome = request()->routeIs('home');
    $ctaHref = $isHome ? '#penawaran' : lroute('contact').'#penawaran';
    $i18n = [
        'add' => __('site.products.add'), 'added' => __('site.products.added'),
        'dec' => __('site.rfq.dec'), 'inc' => __('site.rfq.inc'), 'remove' => __('site.rfq.remove'), 'qty' => __('site.rfq.qty'),
        'none' => __('site.rfq.none'), 'summary' => __('site.rfq.summary'), 'unit' => __('site.rfq.unit'),
        'toDark' => __('site.theme_to_dark'), 'toLight' => __('site.theme_to_light'),
        'pause' => __('site.hero.pause'), 'play' => __('site.hero.play'),
        'sending' => __('site.rfq.sending'),
    ];
    $navItems = [
        ['products', __('site.nav.products'), request()->routeIs('products', 'brand')],
        ['services', __('site.nav.services'), request()->routeIs('services')],
        ['about', __('site.nav.about'), request()->routeIs('about')],
        ['articles', __('site.nav.articles'), request()->routeIs('articles', 'article')],
        ['contact', __('site.nav.contact'), request()->routeIs('contact')],
    ];
    $ld = [
        '@context' => 'https://schema.org', '@type' => 'Organization', 'name' => 'Giant Anugerah',
        'url' => url('/'), 'logo' => url('/favicon.svg'),
    ];
@endphp
<!doctype html>
<html lang="{{ $loc }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ $desc }}">
<link rel="canonical" href="{{ $canonical }}">
@foreach (locales() as $l)
<link rel="alternate" hreflang="{{ $l }}" href="{{ switch_url($l) }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ switch_url('id') }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Giant Anugerah">
<meta property="og:title" content="{{ $fullTitle }}">
<meta property="og:description" content="{{ $desc }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:locale" content="{{ $loc === 'id' ? 'id_ID' : 'en_US' }}">
@if ($ogImage !== '')<meta property="og:image" content="{{ $ogImage }}">@endif
<meta name="twitter:card" content="summary_large_image">
<meta name="robots" content="@yield('robots', 'index,follow')">
<meta name="theme-color" content="#1F3A68">
<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
<link rel="preload" href="{{ asset('fonts/red-hat-display-latin-800-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
<script src="{{ asset('js/theme.js') }}"></script>
<script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@stack('head')
</head>
<body data-t="{{ json_encode($i18n, JSON_UNESCAPED_UNICODE) }}" data-lang="{{ $loc }}" class="@yield('body_class')">
<a class="skip" href="#main">{{ __('site.skip') }}</a>

<header class="site-header">
  <div class="pill">
    <a class="brand" href="{{ lroute('home') }}" aria-label="{{ __('site.home_label') }}">
      @include('partials.logo')
      <span class="brand__word">Giant Anugerah</span>
    </a>
    <nav class="nav" aria-label="{{ __('site.menu') }}">
      @foreach ($navItems as [$route, $label, $active])
        <a href="{{ lroute($route) }}" @if ($active) aria-current="page" @endif>{{ $label }}</a>
      @endforeach
    </nav>
    <button type="button" class="ib menu-btn" data-menu-toggle aria-expanded="false" aria-controls="mobile-panel" aria-label="{{ __('site.menu') }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
    </button>
    <div class="tools">
      @foreach (locales() as $l)
        <a class="lang" href="{{ switch_url($l) }}" hreflang="{{ $l }}" lang="{{ $l }}" data-lang-link="{{ $l }}" @if ($l === $loc) aria-current="true" @endif>{{ strtoupper($l) }}</a>
      @endforeach
      <button type="button" class="ib" data-theme-toggle aria-label="{{ __('site.theme_to_dark') }}">
        <svg class="theme-dark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
        <svg class="theme-light-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
      </button>
      <a class="btn btn--pill" href="{{ $ctaHref }}">{{ __('site.cta') }}<span class="badge" data-rfq-count hidden></span></a>
    </div>
  </div>
  <div class="mobile-panel" id="mobile-panel" data-menu-panel hidden>
    @foreach ($navItems as [$route, $label, $active])
      <a href="{{ lroute($route) }}" @if ($active) aria-current="page" @endif>{{ $label }}</a>
    @endforeach
    <div class="row">
      @foreach (locales() as $l)
        <a class="lang" href="{{ switch_url($l) }}" hreflang="{{ $l }}" lang="{{ $l }}" data-lang-link="{{ $l }}" @if ($l === $loc) aria-current="true" @endif>{{ strtoupper($l) }}</a>
      @endforeach
      <button type="button" class="ib ib--text" data-theme-toggle aria-label="{{ __('site.theme_to_dark') }}">
        <span class="theme-light-icon">{{ __('site.theme_to_dark') }}</span><span class="theme-dark-icon">{{ __('site.theme_to_light') }}</span>
      </button>
    </div>
    <a class="btn" href="{{ $ctaHref }}">{{ __('site.cta') }}</a>
  </div>
</header>

<main id="main">
@yield('content')
</main>

<footer class="site-footer">
  <div class="wrap top">
    <div class="who">
      <strong>Giant Anugerah</strong>
      <span>{{ setting('address') }}</span>
      @php($tel = setting('phone')) @php($mail = setting('email'))
      @if ($tel !== '' || $mail !== '')
        <span>
          @if ($tel !== '')@if ($h = valid_phone_href($tel))<a class="ul ul--quiet" href="{{ $h }}">{{ $tel }}</a>@else{{ $tel }}@endif @endif
          @if ($tel !== '' && $mail !== '') / @endif
          @if ($mail !== '')<a class="ul ul--quiet" href="mailto:{{ $mail }}">{{ $mail }}</a>@endif
        </span>
      @else
        <span>{{ __('site.footer.placeholder_contact') }}</span>
      @endif
      <span>{{ setting('hours_'.$loc) }}</span>
    </div>
    <nav class="foot-nav" aria-label="{{ __('site.menu') }}">
      @foreach ($navItems as [$route, $label])
        <a href="{{ lroute($route) }}">{{ $label }}</a>
      @endforeach
    </nav>
  </div>
  <div class="wrap legal">© {{ __('site.footer.rights', ['year' => date('Y')]) }} {{ __('site.footer.nib', ['nib' => setting('nib')]) }}</div>
</footer>
<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
</body>
</html>
