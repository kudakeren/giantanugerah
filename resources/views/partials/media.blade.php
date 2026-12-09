{{-- $image (storage path or null), $label (placeholder text), $class (extra classes) --}}
<div class="media {{ $class ?? '' }}">
  @if (! empty($image))<img src="{{ media_url($image) }}" alt="{{ $alt ?? '' }}" loading="{{ $eager ?? false ? 'eager' : 'lazy' }}" decoding="async">@else<span>{{ $label ?? '' }}</span>@endif
</div>
