@extends('layouts.app')
@section('title', $brand->name)
@section('description', $brand->tr('intro'))
@section('canonical', lroute('brand', ['brand' => $brand->slug]))

@section('content')
@include('partials.page-head', ['title' => $brand->name, 'lead' => $brand->tr('intro'), 'trail' => [[__('site.nav.products'), lroute('products')]]])
<div class="wrap section">
  <div class="brand-nav" role="navigation" aria-label="{{ __('site.products.other_brands') }}">
    @foreach ($brands as $b)
      <a class="chip" href="{{ lroute('brand', ['brand' => $b->slug]) }}" @if ($b->id === $brand->id) aria-current="page" @endif>{{ $b->name }}</a>
    @endforeach
  </div>
  <div class="pgrid brand-grid">
    @forelse ($brand->products as $p)
      <article class="pcard zoom">
        @include('partials.media', ['image' => $p->image, 'label' => 'Foto: '.$p->tr('name'), 'alt' => $p->tr('name')])
        <h3>{{ $p->tr('name') }}</h3>
        @if ($p->tr('summary'))<p>{{ $p->tr('summary') }}</p>@endif
        <button type="button" class="btn-line add add-btn-lg" data-add data-name="{{ $p->tr('name') }}" data-brand="{{ $brand->name }}">+ {{ __('site.products.add') }}</button>
      </article>
    @empty
      <p class="muted">{{ __('site.products.empty') }}</p>
    @endforelse
  </div>
  <p class="note" data-add-note role="status" aria-live="polite"></p>
</div>
<section class="wrap section" id="penawaran">
  <h2 class="h2">{{ __('site.rfq.title') }}</h2>
  <p class="muted lead-gap">{{ __('site.rfq.lead') }}</p>
  @if (session('inquiry_ok'))<div class="alert alert--ok" role="status" tabindex="-1" data-focus>{{ __('site.rfq.ok') }}</div>@endif
  @include('partials.rfq')
</section>
@endsection
