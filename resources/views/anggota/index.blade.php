@extends('layout')
@section('isi')
<h1>Data Anggota</h1>
<a href="/anggota/tambah" class="btn btn-kuning mb-3">Tambah anggota</a>
<form class="mb-3"><input name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Cari nama atau nomor, lalu Enter"></form>
<table class="table bg-white">
  <tr><th>Nomor</th><th>Nama</th><th>Kelas</th><th>Status</th><th>Aksi</th></tr>
  @foreach($members as $m)
    <tr>
      <td>{{ $m->nomor_anggota }}</td><td>{{ $m->nama }}</td><td>{{ $m->kelas }}</td><td>{{ $m->status }}</td>
      <td>
        <a href="/anggota/{{ $m->id }}/ubah">Ubah</a>
        <form method="post" action="/anggota/{{ $m->id }}" class="d-inline" onsubmit="return confirm('Hapus anggota ini?')">
          @csrf @method('DELETE') <button class="btn btn-link text-danger p-0">Hapus</button>
        </form>
      </td>
    </tr>
  @endforeach
</table>
@endsection