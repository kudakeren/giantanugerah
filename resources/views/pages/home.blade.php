@extends('layouts.app')

@section('title', '')
@section('canonical', lroute('home'))

@section('content')
@php($loc = app()->getLocale())

{{-- Hero carousel --}}
<section class="hero" data-carousel aria-roledescription="carousel" aria-label="{{ __('site.hero.label') }}">
  @foreach ($slides as $i => $s)
    <div class="slide @if ($i === 0) is-active @endif" role="group" aria-roledescription="slide" aria-label="{{ $i + 1 }} / {{ count($slides) }}" @if ($i !== 0) aria-hidden="true" @endif>
      <div class="slide__media">@if ($s->image)<img src="{{ media_url($s->image) }}" alt="" @if ($i > 0) loading="lazy" @endif decoding="async">@endif</div>
      <div class="slide__scrim" aria-hidden="true"></div>
      @if (! $s->image && $s->caption)<div class="slide__caption">{{ $s->caption }}</div>@endif
      <div class="slide__body">
        @if ($i === 0)<h1 class="slide__title">{{ $s->tr('title') }}</h1>@else<h2 class="slide__title">{{ $s->tr('title') }}</h2>@endif
        @if ($s->tr('text'))<p class="slide__text">{{ $s->tr('text') }}</p>@endif
        @if ($s->tr('cta'))<a class="btn-white" href="{{ safe_internal_url($s->cta_url, $loc) }}" @if ($i !== 0) tabindex="-1" @endif>{{ $s->tr('cta') }}</a>@endif
      </div>
    </div>
  @endforeach
  @if (count($slides) > 1)
  <div class="hero-ctrl"><div class="hero-ctrl__inner">
    <button type="button" data-prev aria-label="{{ __('site.hero.prev') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
    @foreach ($slides as $i => $s)
      <button type="button" class="dot" data-dot="{{ $i }}" aria-label="{{ __('site.hero.goto', ['n' => $i + 1, 'total' => count($slides)]) }}" @if ($i === 0) aria-current="true" @endif><span></span></button>
    @endforeach
    <button type="button" data-next aria-label="{{ __('site.hero.next') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
    <button type="button" class="play" data-play data-paused="false" aria-label="{{ __('site.hero.pause') }}">
      <svg class="i-pause" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4" height="14"/><rect x="14" y="5" width="4" height="14"/></svg>
      <svg class="i-play" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 5l12 7-12 7z"/></svg>
    </button>
  </div></div>
  @endif
</section>

{{-- Brand cards overlapping the hero --}}
@if ($brands->isNotEmpty())
<div class="wrap brand-panel rv">
  <nav class="brand-cards" aria-label="{{ __('site.brands_nav') }}">
    @foreach ($brands as $b)
      <a class="bcard" href="{{ lroute('brand', ['brand' => $b->slug]) }}" data-brand-tab="{{ $b->slug }}">
        <span class="bcard__name">{{ $b->name }}</span>
        <span class="bcard__cat">{{ $b->tr('category') }}</span>
        <span class="bcard__go">{{ __('site.see_products') }} <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></span>
      </a>
    @endforeach
  </nav>
</div>

{{-- Products --}}
<section class="wrap section" id="produk" data-tabs>
  <div class="head-row">
    <h2 class="h2 rv">{{ __('site.products.title') }}</h2>
    <p>{{ __('site.products.lead') }}</p>
  </div>
  <div class="tabs" role="tablist" aria-label="{{ __('site.products.title') }}">
    @foreach ($brands as $i => $b)
      <button type="button" class="tab" role="tab" id="tab-{{ $b->slug }}" data-tab="{{ $b->slug }}" aria-controls="panel-{{ $b->slug }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}" tabindex="{{ $i === 0 ? '0' : '-1' }}">{{ $b->name }}</button>
    @endforeach
  </div>
  @foreach ($brands as $i => $b)
    <div class="tabpanel g75" role="tabpanel" id="panel-{{ $b->slug }}" aria-labelledby="tab-{{ $b->slug }}" @if ($i !== 0) hidden @endif>
      <div class="zoom">@include('partials.media', ['image' => $b->image, 'label' => 'Foto produk '.$b->name, 'alt' => $b->name])</div>
      <div class="stack">
        <h3 class="h3">{{ $b->name }}</h3>
        <p class="lead">{{ $b->tr('intro') }}</p>
        <ul class="list">
          @foreach ($b->products as $p)
            <li>
              <span class="nm">{{ $p->tr('name') }}</span>
              <button type="button" class="add-btn" data-add data-name="{{ $p->tr('name') }}" data-brand="{{ $b->name }}" aria-label="{{ __('site.products.add') }}: {{ $p->tr('name') }}">+ {{ __('site.products.add') }}</button>
            </li>
          @endforeach
        </ul>
        <p class="note" data-add-note role="status" aria-live="polite"></p>
        <a class="ul" href="{{ lroute('brand', ['brand' => $b->slug]) }}">{{ __('site.products.all', ['brand' => $b->name]) }}</a>
      </div>
    </div>
  @endforeach
</section>
@endif

{{-- Managed Services --}}
<section class="section section--warm" id="layanan">
  <div class="wrap g2 top">
    <div class="zoom rv">@include('partials.media', ['image' => setting('services_image') ?: null, 'label' => __('site.services.photo'), 'class' => 'media--warm', 'alt' => ''])</div>
    <div class="stack-18">
      <h2 class="h2 rv">{{ __('site.services.title') }}</h2>
      <p>{{ __('site.services.lead') }}</p>
      <dl class="svc">
        @foreach ($services as $sv)
          <div><dt>{{ $sv->tr('title') }}</dt><dd>{{ $sv->tr('text') }}</dd></div>
        @endforeach
      </dl>
      <a class="ul" href="{{ lroute('services') }}">{{ __('site.services.more') }}</a>
    </div>
  </div>
</section>

{{-- Trust --}}
<section class="wrap section">
  <div class="head-row">
    <h2 class="h2 rv">{{ setting('founded_year') !== '' ? __('site.trust.title_since', ['year' => setting('founded_year')]) : __('site.trust.title_years') }}</h2>
    <p>{{ __('site.trust.lead') }}</p>
  </div>
  @if ($clients->isNotEmpty())
    <div class="g6 rv">
      @foreach ($clients as $c)
        <div class="logo-tile">@if ($c->logo)<img src="{{ media_url($c->logo) }}" alt="{{ $c->name }}" loading="lazy">@else{{ $c->name }}@endif</div>
      @endforeach
    </div>
  @else
    <div class="facts rv">
      @foreach (__('site.about.facts') as [$a, $b2])
        <div><strong>{{ $a }}</strong><span>{{ $b2 }}</span></div>
      @endforeach
    </div>
  @endif
</section>

{{-- Process --}}
<section class="section section--soft">
  <div class="wrap">
    <h2 class="h2 rv process-title">{{ __('site.process.title') }}</h2>
    <ol class="g5 steps rv">
      @foreach (__('site.process.steps') as $n => [$t, $d])
        <li><div class="n">{{ $n + 1 }}</div><div class="t">{{ $t }}</div><div class="d">{{ $d }}</div></li>
      @endforeach
    </ol>
  </div>
</section>

{{-- Articles --}}
@if ($articles->isNotEmpty())
<section class="wrap section">
  <div class="head-row">
    <h2 class="h2 rv">{{ __('site.articles.page_title') }}</h2>
    <p><a class="ul" href="{{ lroute('articles') }}">{{ __('site.articles.back') }}</a></p>
  </div>
  <div class="card-grid rv">
    @foreach ($articles as $a)
      @include('partials.article-card', ['a' => $a])
    @endforeach
  </div>
</section>
@endif

{{-- RFQ --}}
<section class="wrap section" id="penawaran">
  <h2 class="h2 rv">{{ __('site.rfq.title') }}</h2>
  <p class="muted lead-gap">{{ __('site.rfq.lead') }}</p>
  @if (session('inquiry_ok'))<div class="alert alert--ok" role="status" tabindex="-1" data-focus>{{ __('site.rfq.ok') }}</div>@endif
  @include('partials.rfq')
</section>
@endsection
