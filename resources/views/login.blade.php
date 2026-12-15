@extends('layout')
@section('isi')
<div class="mx-auto" style="max-width:380px; margin-top:6vh">
  <div class="bg-white border rounded-4 p-4 p-md-5">
    <img src="/images/logo.jfif" alt="Logo SMA Negeri 1 Makale" height="64" class="mb-3">
    <h1 class="h3 mb-1">Selamat datang</h1>
    <p class="text-muted mb-4">Masuk untuk mencari dan meminjam buku.</p>
    <form method="post" action="/login">
      @csrf
      @error('username') <div class="alert alert-warning">{{ $message }}</div> @enderror
      <label class="form-label">Username</label>
      <input name="username" value="{{ old('username') }}" class="form-control mb-3" autofocus>
      <label class="form-label">Password</label>
      <input name="password" type="password" class="form-control mb-4">
      <button class="btn btn-kuning w-100">Masuk</button>
    </form>
  </div>
</div>
@endsection