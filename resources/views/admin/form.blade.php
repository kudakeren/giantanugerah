@extends('admin.layout')
@section('title', $title)
@section('content')
<h1>{{ $item->exists ? 'Ubah' : 'Tambah' }} {{ strtolower($title) }}</h1>
<form class="card form" method="post" enctype="multipart/form-data"
  action="{{ $item->exists ? route('admin.'.$route.'.update', $item->id) : route('admin.'.$route.'.store') }}">
  @csrf @if ($item->exists) @method('PUT') @endif
  @foreach ($fields as $f)
    @php($n = $f['name'])
    @php($val = old($n, $item->{$n} ?? ($f['type'] === 'number' ? 0 : ($f['type'] === 'bool' ? true : ''))))
    <label class="f f-{{ $f['type'] }}">
      @if ($f['type'] === 'bool')
        <span><input type="checkbox" name="{{ $n }}" value="1" @checked($item->exists ? (bool) old($n, $item->{$n}) : (bool) old($n, true))> {{ $f['label'] }}</span>
      @else
        <span>{{ $f['label'] }}</span>
        @if ($f['type'] === 'textarea')
          <textarea name="{{ $n }}" rows="{{ $f['rows'] ?? 4 }}">{{ $val }}</textarea>
        @elseif ($f['type'] === 'select')
          <select name="{{ $n }}">@foreach ($f['options'] as $k => $l)<option value="{{ $k }}" @selected((string) $val === (string) $k)>{{ $l }}</option>@endforeach</select>
        @elseif ($f['type'] === 'image')
          @if ($item->{$n} ?? null)<img class="thumb" src="{{ media_url($item->{$n}) }}" alt=""><label class="chk"><input type="checkbox" name="remove_{{ $n }}" value="1"> Hapus gambar</label>@endif
          <input type="file" name="{{ $n }}" accept="image/jpeg,image/png,image/webp">
        @elseif ($f['type'] === 'number')
          <input type="number" name="{{ $n }}" value="{{ $val }}" min="0" max="9999">
        @else
          <input type="text" name="{{ $n }}" value="{{ $val }}">
        @endif
      @endif
      @if (! empty($f['hint']))<small>{{ $f['hint'] }}</small>@endif
    </label>
  @endforeach
  <div class="row"><button class="btn">Simpan</button><a class="btn ghost" href="{{ route('admin.'.$route.'.index') }}">Batal</a></div>
</form>
@endsection
