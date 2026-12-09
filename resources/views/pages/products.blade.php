@extends('layouts.app')
@section('title', __('site.products.page_title'))
@section('description', __('site.products.page_lead'))
@section('canonical', lroute('products'))

@section('content')
@include('partials.page-head', ['title' => __('site.products.page_title'), 'lead' => __('site.products.page_lead')])
<div class="wrap section" data-rfq-add-scope>
  @forelse ($brands as $b)
    <section class="brand-block" id="{{ $b->slug }}">
      <div class="g75">
        <div class="zoom">@include('partials.media', ['image' => $b->image, 'label' => 'Foto produk '.$b->name, 'alt' => $b->name])</div>
        <div class="stack-18">
          <h2 class="h2">{{ $b->name }}</h2>
          <p class="lead">{{ $b->tr('intro') }}</p>
          <ul class="list">
            @foreach ($b->products as $p)
              <li><span class="nm">{{ $p->tr('name') }}@if ($p->tr('summary'))<small>{{ $p->tr('summary') }}</small>@endif</span>
                <button type="button" class="add-btn" data-add data-name="{{ $p->tr('name') }}" data-brand="{{ $b->name }}" aria-label="{{ __('site.products.add') }}: {{ $p->tr('name') }}">+ {{ __('site.products.add') }}</button></li>
            @endforeach
          </ul>
          <p class="note" data-add-note role="status" aria-live="polite"></p>
          <a class="ul" href="{{ lroute('brand', ['brand' => $b->slug]) }}">{{ __('site.products.all', ['brand' => $b->name]) }}</a>
        </div>
      </div>
    </section>
  @empty
    <p class="muted">{{ __('site.products.empty') }}</p>
  @endforelse
</div>
<section class="wrap section" id="penawaran">
  <h2 class="h2">{{ __('site.rfq.title') }}</h2>
  <p class="muted lead-gap">{{ __('site.rfq.lead') }}</p>
  @if (session('inquiry_ok'))<div class="alert alert--ok" role="status" tabindex="-1" data-focus>{{ __('site.rfq.ok') }}</div>@endif
  @include('partials.rfq')
</section>
@endsection
