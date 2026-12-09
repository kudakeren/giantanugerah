<section class="page-head">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb">
      <a href="{{ lroute('home') }}">Giant Anugerah</a><span aria-hidden="true">/</span>
      @foreach (($trail ?? []) as [$label, $href])
        <a href="{{ $href }}">{{ $label }}</a><span aria-hidden="true">/</span>
      @endforeach
      <span aria-current="page">{{ $title }}</span>
    </nav>
    <h1>{{ $title }}</h1>
    @if (! empty($lead))<p>{{ $lead }}</p>@endif
  </div>
</section>
