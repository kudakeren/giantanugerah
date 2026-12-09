@extends('admin.layout')
@section('title', 'Ringkasan')
@section('content')
<h1>Ringkasan</h1>
<div class="stats">
  @foreach ($counts as $label => $n)<div class="card stat"><b>{{ $n }}</b><span>{{ $label }}</span></div>@endforeach
</div>
<h2>Permintaan terbaru</h2>
@include('admin.inquiries.table', ['items' => $latest])
@endsection
