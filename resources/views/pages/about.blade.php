@extends('layouts.app')
@section('title', __('site.about.page_title'))
@section('description', __('site.about.page_lead'))
@section('canonical', lroute('about'))

@section('content')
@include('partials.page-head', ['title' => __('site.about.page_title'), 'lead' => __('site.about.page_lead')])
<section class="wrap section">
  <div class="g2 top">
    <div class="zoom">@include('partials.media', ['image' => setting('about_image') ?: null, 'label' => __('site.about.photo'), 'alt' => ''])</div>
    <div class="stack-18">
      <h2 class="h2">{{ __('site.about.who_title') }}</h2>
      <p class="lead">{{ __('site.about.who_1') }}</p>
      <p>{{ __('site.about.who_2') }}</p>
    </div>
  </div>
</section>
<section class="section section--soft"><div class="wrap">
  <div class="facts">@foreach (__('site.about.facts') as [$a, $b])<div><strong>{{ $a }}</strong><span>{{ $b }}</span></div>@endforeach</div>
</div></section>
@if ($clients->isNotEmpty())
<section class="wrap section">
  <h2 class="h2 process-title">{{ setting('founded_year') !== '' ? __('site.trust.title_since', ['year' => setting('founded_year')]) : __('site.trust.title_years') }}</h2>
  <div class="g6">@foreach ($clients as $c)<div class="logo-tile">@if ($c->logo)<img src="{{ media_url($c->logo) }}" alt="{{ $c->name }}" loading="lazy">@else{{ $c->name }}@endif</div>@endforeach</div>
</section>
@endif
<section class="cta-band"><div class="wrap"><h2 class="h2">{{ __('site.about.cta_title') }}</h2><a class="btn" href="{{ lroute('contact') }}#penawaran">{{ __('site.cta') }}</a></div></section>
@endsection
