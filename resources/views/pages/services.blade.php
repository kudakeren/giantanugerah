@extends('layouts.app')
@section('title', __('site.services.page_title'))
@section('description', __('site.services.page_lead'))
@section('canonical', lroute('services'))

@section('content')
@include('partials.page-head', ['title' => __('site.services.page_title'), 'lead' => __('site.services.page_lead')])
<section class="section section--warm">
  <div class="wrap g2 top">
    <div class="zoom">@include('partials.media', ['image' => setting('services_image') ?: null, 'label' => __('site.services.photo'), 'class' => 'media--warm', 'alt' => ''])</div>
    <div class="stack-18">
      <h2 class="h2">{{ __('site.services.title') }}</h2>
      <p class="lead">{{ __('site.services.lead') }}</p>
      <dl class="svc">
        @foreach ($services as $sv)<div><dt>{{ $sv->tr('title') }}</dt><dd>{{ $sv->tr('text') }}</dd></div>@endforeach
      </dl>
    </div>
  </div>
</section>
<section class="wrap section">
  <h2 class="h2 process-title">{{ __('site.services.how_title') }}</h2>
  <ol class="steps g5 steps--4">
    @foreach (__('site.services.how') as $n => [$t, $d])
      <li><div class="n">{{ $n + 1 }}</div><div class="t">{{ $t }}</div><div class="d">{{ $d }}</div></li>
    @endforeach
  </ol>
</section>
<section class="cta-band"><div class="wrap"><h2 class="h2">{{ __('site.services.cta_title') }}</h2><a class="btn" href="{{ lroute('contact') }}#penawaran">{{ __('site.cta') }}</a></div></section>
@endsection
