<a class="acard zoom" href="{{ lroute('article', ['article' => $a->slug]) }}">
  @include('partials.media', ['image' => $a->image, 'label' => $a->tr('title'), 'class' => 'media--wide', 'alt' => ''])
  <time datetime="{{ $a->published_at?->toDateString() }}">{{ $a->published_at?->translatedFormat('j F Y') }}</time>
  <h3>{{ $a->tr('title') }}</h3>
  <p>{{ $a->tr('excerpt') }}</p>
</a>
