@extends('admin.layout')
@section('title', 'Akun')
@section('content')
<h1>Akun admin</h1>
<form class="card form narrow" method="post" action="{{ route('admin.account.update') }}" autocomplete="off">
  @csrf @method('PUT')
  <label class="f"><span>Email</span><input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required maxlength="190"></label>
  <label class="f"><span>Kata sandi saat ini (wajib)</span><input type="password" name="current_password" required autocomplete="current-password"></label>
  <label class="f"><span>Kata sandi baru (min. 12 karakter, huruf besar-kecil dan angka; kosongkan bila tidak diganti)</span><input type="password" name="password" autocomplete="new-password" maxlength="200"></label>
  <label class="f"><span>Ulangi kata sandi baru</span><input type="password" name="password_confirmation" autocomplete="new-password" maxlength="200"></label>
  <button class="btn">Simpan</button>
</form>
@endsection
