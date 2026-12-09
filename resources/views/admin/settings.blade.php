@extends('admin.layout')
@section('title', 'Pengaturan')
@section('content')
<h1>Pengaturan situs</h1>
<form class="card form" method="post" enctype="multipart/form-data" action="{{ route('admin.settings.update') }}">
  @csrf @method('PUT')
  @foreach ($schema as $key => [$label, $type])
    <label class="f">
      <span>{{ $label }}</span>
      @if ($type === 'textarea')<textarea name="{{ $key }}" rows="3">{{ old($key, $values[$key] ?? '') }}</textarea>
      @elseif ($type === 'image')
        @if (! empty($values[$key]))<img class="thumb" src="{{ media_url($values[$key]) }}" alt=""><label class="chk"><input type="checkbox" name="remove_{{ $key }}" value="1"> Hapus gambar</label>@endif
        <input type="file" name="{{ $key }}" accept="image/jpeg,image/png,image/webp">
      @else<input type="text" name="{{ $key }}" value="{{ old($key, $values[$key] ?? '') }}">@endif
    </label>
  @endforeach
  <button class="btn">Simpan</button>
</form>
@endsection
