@extends('layouts.app')
@section('title', __('site.articles.page_title'))
@section('description', __('site.articles.page_lead'))
@section('canonical', lroute('articles').($articles->currentPage() > 1 ? '?page='.$articles->currentPage() : ''))

@section('content')
@include('partials.page-head', ['title' => __('site.articles.page_title'), 'lead' => __('site.articles.page_lead')])
<section class="wrap section">
  @if ($articles->isEmpty())
    <p class="muted">{{ __('site.articles.empty') }}</p>
  @else
    <div class="card-grid">@foreach ($articles as $a)@include('partials.article-card', ['a' => $a])@endforeach</div>
    @if ($articles->hasPages())
      <nav class="pager" aria-label="Pagination">
        @if ($articles->onFirstPage())<span class="disabled">{{ __('site.articles.prev') }}</span>@else<a href="{{ $articles->previousPageUrl() }}" rel="prev">{{ __('site.articles.prev') }}</a>@endif
        @foreach (range(1, $articles->lastPage()) as $n)
          @if ($n === $articles->currentPage())<span aria-current="page">{{ $n }}</span>@else<a href="{{ $articles->url($n) }}">{{ $n }}</a>@endif
        @endforeach
        @if ($articles->hasMorePages())<a href="{{ $articles->nextPageUrl() }}" rel="next">{{ __('site.articles.next') }}</a>@else<span class="disabled">{{ __('site.articles.next') }}</span>@endif
      </nav>
    @endif
  @endif
</section>
@endsection
