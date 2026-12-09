{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
@foreach ($entries as $e)
  <url>
    <loc>{{ $e['loc'] }}</loc>
@foreach ($e['alts'] as $l => $href)
    <xhtml:link rel="alternate" hreflang="{{ $l }}" href="{{ $href }}"/>
@endforeach
@if ($e['lastmod'])
    <lastmod>{{ $e['lastmod'] }}</lastmod>
@endif
  </url>
@endforeach
</urlset>
