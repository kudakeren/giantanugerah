@extends('layouts.app')
@section('title', __('site.contact.page_title'))
@section('description', __('site.contact.page_lead'))
@section('canonical', lroute('contact'))

@section('content')
@include('partials.page-head', ['title' => __('site.contact.page_title'), 'lead' => __('site.contact.page_lead')])
<section class="wrap section" id="penawaran">
  @if (session('inquiry_ok'))<div class="alert alert--ok" role="status" tabindex="-1" data-focus>{{ __('site.rfq.ok') }}</div>@endif
  @include('partials.rfq')
</section>
<section class="section section--soft"><div class="wrap g2 top">
  <h2 class="h2">{{ __('site.contact.details') }}</h2>
  <dl class="contact-list">
    <div><dt>{{ __('site.contact.address') }}</dt><dd>{{ setting('address') }}</dd></div>
    <div><dt>{{ __('site.contact.phone') }}</dt><dd>@if (setting('phone') !== '')@if ($h = valid_phone_href(setting('phone')))<a class="ul" href="{{ $h }}">{{ setting('phone') }}</a>@else{{ setting('phone') }}@endif @else [TELEPON]@endif</dd></div>
    <div><dt>{{ __('site.contact.email') }}</dt><dd>@if (setting('email') !== '')<a class="ul" href="mailto:{{ setting('email') }}">{{ setting('email') }}</a>@else [EMAIL]@endif</dd></div>
    <div><dt>{{ __('site.contact.hours') }}</dt><dd>{{ setting('hours_'.app()->getLocale()) }}</dd></div>
  </dl>
</div></section>
@endsection
