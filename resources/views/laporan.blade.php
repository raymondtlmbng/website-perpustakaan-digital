@extends('layout')
@section('isi')
<h1 class="d-print-none">Laporan</h1>
<form class="d-flex flex-wrap gap-2 mb-4 d-print-none">
  <input type="date" name="dari" value="{{ $dari }}" class="form-control w-auto">
  <input type="date" name="sampai" value="{{ $sampai }}" class="form-control w-auto">
  <button class="btn btn-kuning">Tampilkan</button>
  <button type="button" class="btn btn-success" onclick="window.print()">Cetak / Simpan PDF</button>
</form>

<div class="text-center mb-3">
  <img src="/images/logo.jfif" alt="Logo" height="70" class="mb-2">
  <h4 class="mb-0">LAPORAN PEMINJAMAN DAN DENDA</h4>
  <div>Perpustakaan SMA Negeri 1 Makale</div>
  <div>Periode {{ \Carbon\Carbon::parse($dari)->format('d-m-Y') }} s.d. {{ \Carbon\Carbon::parse($sampai)->format('d-m-Y') }}</div>
</div>

<table class="table table-bordered bg-white">
  <tr><th>No</th><th>Tgl pinjam</th><th>Anggota</th><th>Buku</th><th>Jatuh tempo</th><th>Kembali</th><th>Denda</th></tr>
  @forelse($loans as $l)
    <tr>
      <td>{{ $loop->iteration }}</td>
      <td>{{ $l->tanggal_pinjam->format('d-m-Y') }}</td>
      <td>{{ $l->member->nama }}</td>
      <td>{{ $l->book->judul }}</td>
      <td>{{ $l->jatuh_tempo->format('d-m-Y') }}</td>
      <td>{{ $l->tanggal_kembali?->format('d-m-Y') ?? 'Belum' }}</td>
      <td>
        @if($l->fine) Rp{{ number_format($l->fine->nominal, 0, ',', '.') }} ({{ $l->fine->lunas ? 'lunas' : 'belum lunas' }}) @else - @endif
      </td>
    </tr>
  @empty
    <tr><td colspan="7" class="text-center">Tidak ada transaksi pada periode ini.</td></tr>
  @endforelse
</table>

<p>
  Jumlah transaksi: <b>{{ $loans->count() }}</b><br>
  Total denda: <b>Rp{{ number_format($totalDenda, 0, ',', '.') }}</b><br>
  Denda belum lunas: <b>Rp{{ number_format($belumLunas, 0, ',', '.') }}</b>
</p>
@endsection