@extends('admin.layout')
@section('title', $title)
@section('content')
<div class="row"><h1>{{ $title }}</h1><a class="btn" href="{{ route('admin.'.$route.'.create') }}">Tambah</a></div>
<div class="card scroll"><table>
  <thead><tr>@foreach ($columns as $label => $fn)<th>{{ $label }}</th>@endforeach<th></th></tr></thead>
  <tbody>
  @forelse ($items as $m)
    <tr>@foreach ($columns as $fn)<td>{{ $fn($m) }}</td>@endforeach
    <td class="act">
      <a class="btn ghost sm" href="{{ route('admin.'.$route.'.edit', $m->id) }}">Ubah</a>
      <form method="post" action="{{ route('admin.'.$route.'.destroy', $m->id) }}" data-confirm="Hapus data ini?">@csrf @method('DELETE')<button class="btn danger sm">Hapus</button></form>
    </td></tr>
  @empty
    <tr><td colspan="{{ count($columns) + 1 }}" class="muted">Belum ada data.</td></tr>
  @endforelse
  </tbody></table></div>
{{ $items->links('admin.pager') }}
@endsection
