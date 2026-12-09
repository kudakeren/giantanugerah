@extends('admin.layout')
@section('title', 'Permintaan #'.$i->id)
@section('content')
<div class="row"><h1>Permintaan #{{ $i->id }}</h1><a class="btn ghost" href="{{ route('admin.inquiries.index') }}">Kembali</a></div>
<div class="card detail">
  <dl>
    <dt>Tanggal</dt><dd>{{ $i->created_at?->format('d M Y H:i') }}</dd>
    <dt>Nama</dt><dd>{{ $i->name }}</dd>
    <dt>Perusahaan</dt><dd>{{ $i->company }}</dd>
    <dt>Email</dt><dd>{{ $i->email }}</dd>
    <dt>Telepon</dt><dd>{{ $i->phone }}</dd>
    <dt>Bahasa</dt><dd>{{ $i->locale }}</dd>
    <dt>Catatan</dt><dd class="pre">{{ $i->notes }}</dd>
  </dl>
  <h2>Daftar kebutuhan</h2>
  <table><thead><tr><th>Produk</th><th>Brand</th><th>Jumlah</th><th>Satuan</th></tr></thead><tbody>
  @foreach ($i->items ?? [] as $it)<tr><td>{{ $it['name'] ?? '' }}</td><td>{{ $it['brand'] ?? '' }}</td><td>{{ $it['qty'] ?? '' }}</td><td>{{ $it['unit'] ?? '' }}</td></tr>@endforeach
  </tbody></table>
  <form class="row" method="post" action="{{ route('admin.inquiries.update', $i->id) }}">@csrf @method('PUT')
    <select name="status">@foreach (\App\Models\Inquiry::STATUSES as $s)<option value="{{ $s }}" @selected($i->status === $s)>{{ $s }}</option>@endforeach</select>
    <button class="btn">Perbarui status</button></form>
  <form method="post" action="{{ route('admin.inquiries.destroy', $i->id) }}" data-confirm="Hapus permintaan ini?">@csrf @method('DELETE')<button class="btn danger">Hapus</button></form>
</div>
@endsection
