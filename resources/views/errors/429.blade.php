@php(app()->setLocale(in_array(request()->segment(1), locales(), true) ? request()->segment(1) : 'id'))
@extends('layouts.app')
@section('title', __('site.error.429_title'))
@section('robots', 'noindex')
@section('content')
<section class="wrap err-page"><div>
  <div class="code" aria-hidden="true">429</div>
  <h1 class="h2">{{ __('site.error.429_title') }}</h1>
  <p class="lead lead-gap">{{ __('site.error.429_text') }}</p>
  <a class="btn" href="{{ lroute('home') }}">{{ __('site.error.home') }}</a>
</div></section>
@endsection
