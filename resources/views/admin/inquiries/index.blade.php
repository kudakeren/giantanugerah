@extends('admin.layout')
@section('title', 'Permintaan penawaran')
@section('content')
<div class="row"><h1>Permintaan penawaran</h1><a class="btn ghost" href="{{ route('admin.inquiries.export') }}">Unduh CSV</a></div>
<form class="row filter" method="get">
  <input type="search" name="q" value="{{ $term }}" placeholder="Cari nama, perusahaan, email" maxlength="100">
  <select name="status"><option value="">Semua status</option>@foreach (\App\Models\Inquiry::STATUSES as $s)<option value="{{ $s }}" @selected($status === $s)>{{ $s }}</option>@endforeach</select>
  <button class="btn">Cari</button>
</form>
@include('admin.inquiries.table')
{{ $items->links('admin.pager') }}
@endsection
