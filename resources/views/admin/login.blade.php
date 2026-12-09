@extends('admin.layout')
@section('title', 'Masuk')
@section('content')
<form class="card narrow" method="post" action="{{ route('admin.login.post') }}" autocomplete="on">
  @csrf
  <h1>Masuk admin</h1>
  <label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" maxlength="190"></label>
  <label>Kata sandi<input type="password" name="password" required autocomplete="current-password" maxlength="200"></label>
  <button class="btn">Masuk</button>
</form>
@endsection
