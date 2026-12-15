@extends('layout')
@section('isi')
<h1>Peminjaman</h1>
<form method="post" action="/pinjam" class="d-flex flex-wrap gap-2 mb-4">
  @csrf
  <select name="member_id" class="form-select w-auto" required>
    <option value="">Pilih anggota</option>
    @foreach($members as $m) <option value="{{ $m->id }}">{{ $m->nomor_anggota }} - {{ $m->nama }}</option> @endforeach
  </select>
  <select name="book_id" class="form-select w-auto" required>
    <option value="">Pilih buku</option>
    @foreach($books as $b) <option value="{{ $b->id }}">{{ $b->judul }}</option> @endforeach
  </select>
  <button class="btn btn-kuning">Pinjamkan</button>
</form>
<div class="table-responsive">
<table class="table bg-white">
  <tr><th>Anggota</th><th>Buku</th><th>Jatuh tempo</th><th>Kembali</th><th>Denda</th><th>Aksi</th></tr>
  @foreach($loans as $l)
    <tr>
      <td>{{ $l->member->nama }}</td>
      <td>{{ $l->book->judul }}</td>
      <td>{{ $l->jatuh_tempo->format('d-m-Y') }}</td>
      <td>{{ $l->tanggal_kembali?->format('d-m-Y') ?? '-' }}</td>
      <td>
        @if($l->fine) Rp{{ number_format($l->fine->nominal, 0, ',', '.') }} ({{ $l->fine->lunas ? 'lunas' : 'belum' }}) @else - @endif
      </td>
      <td>
        @if($l->status === 'dipinjam')
          <form method="post" action="/pinjam/{{ $l->id }}/kembali">@csrf <button class="btn btn-sm btn-success">Kembalikan</button></form>
        @elseif($l->fine && ! $l->fine->lunas)
          <form method="post" action="/denda/{{ $l->fine->id }}/lunas">@csrf <button class="btn btn-sm btn-kuning">Lunas</button></form>
        @endif
      </td>
    </tr>
  @endforeach
</table>
</div>
@endsection