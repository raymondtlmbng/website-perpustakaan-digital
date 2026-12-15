@extends('layout')
@section('isi')
<h1>{{ $user->exists ? 'Ubah' : 'Tambah' }} Akun</h1>
@if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
<form method="post" action="{{ $user->exists ? "/akun/$user->id" : '/akun' }}" style="max-width:480px">
  @csrf @if($user->exists) @method('PUT') @endif
  <label class="form-label">Nama</label>
  <input name="name" value="{{ old('name', $user->name) }}" class="form-control mb-2">
  <label class="form-label">Username</label>
  <input name="username" value="{{ old('username', $user->username) }}" class="form-control mb-2">
  <label class="form-label">Peran</label>
  <select name="role" class="form-select mb-2">
    @foreach(['admin', 'petugas', 'anggota'] as $role)
      <option value="{{ $role }}" @selected(old('role', $user->role) === $role)>{{ $role }}</option>
    @endforeach
  </select>
  <label class="form-label">Password {{ $user->exists ? '(kosongkan jika tidak diganti)' : '' }}</label>
  <input name="password" type="password" class="form-control mb-3">
  <button class="btn btn-kuning">Simpan</button>
</form>
@endsection