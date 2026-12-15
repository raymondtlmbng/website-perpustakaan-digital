@extends('layout')
@section('isi')
<h1>Kelola Akun</h1>
<a href="/akun/tambah" class="btn btn-kuning mb-3">Tambah akun petugas/admin</a>
<table class="table bg-white">
  <tr><th>Nama</th><th>Username</th><th>Peran</th><th>Aksi</th></tr>
  @foreach($users as $u)
    <tr>
      <td>{{ $u->name }}</td><td>{{ $u->username }}</td><td>{{ $u->role }}</td>
      <td>
        <a href="/akun/{{ $u->id }}/ubah">Ubah</a>
        <form method="post" action="/akun/{{ $u->id }}" class="d-inline" onsubmit="return confirm('Hapus akun ini?')">
          @csrf @method('DELETE') <button class="btn btn-link text-danger p-0">Hapus</button>
        </form>
      </td>
    </tr>
  @endforeach
</table>
@endsection