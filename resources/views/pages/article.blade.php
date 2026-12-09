@extends('layouts.app')
@section('title', $article->tr('title'))
@section('description', $article->tr('excerpt'))
@section('canonical', lroute('article', ['article' => $article->slug]))
@if ($article->image)@section('og_image', media_url($article->image))@endif

@section('content')
@include('partials.page-head', ['title' => $article->tr('title'), 'lead' => null, 'trail' => [[__('site.articles.page_title'), lroute('articles')]]])
<article class="wrap section">
  <p class="muted t-sm article-date"><time datetime="{{ $article->published_at->toDateString() }}">{{ __('site.articles.published', ['date' => $article->published_at->translatedFormat('j F Y')]) }}</time></p>
  @if ($article->image)<div class="article-img">@include('partials.media', ['image' => $article->image, 'label' => '', 'class' => 'media--wide', 'alt' => '', 'eager' => true])</div>@endif
  <div class="prose">{!! md($article->tr('body')) !!}</div>
</article>
@if ($others->isNotEmpty())
<section class="section section--soft"><div class="wrap">
  <h2 class="h2 process-title">{{ __('site.articles.more') }}</h2>
  <div class="card-grid">@foreach ($others as $a)@include('partials.article-card', ['a' => $a])@endforeach</div>
</div></section>
@endif
<section class="cta-band"><div class="wrap"><h2 class="h2">{{ __('site.articles.cta_title') }}</h2><a class="btn" href="{{ lroute('contact') }}#penawaran">{{ __('site.cta') }}</a></div></section>
@endsection
