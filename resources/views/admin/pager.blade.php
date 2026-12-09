@if ($paginator->hasPages())
<nav class="pager" aria-label="Halaman">
  @if (! $paginator->onFirstPage())<a class="btn ghost sm" href="{{ $paginator->previousPageUrl() }}">Sebelumnya</a>@endif
  <span>Hal. {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
  @if ($paginator->hasMorePages())<a class="btn ghost sm" href="{{ $paginator->nextPageUrl() }}">Berikutnya</a>@endif
</nav>
@endif
