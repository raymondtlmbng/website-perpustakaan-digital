@extends('layout')
@section('isi')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
  <div>
    <h1 class="mb-1">Katalog Buku</h1>
    <p class="text-muted mb-0">{{ $books->count() }} judul ditemukan</p>
  </div>
  @can('kelola') <a href="/buku/tambah" class="btn btn-kuning">Tambah buku</a> @endcan
</div>

<form class="row g-2 mb-4">
  <div class="col-12 col-md">
    <input name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Cari judul atau pengarang">
  </div>
  <div class="col-8 col-md-3">
    <select name="kategori" class="form-select">
      <option value="">Semua kategori</option>
      @foreach($categories as $c)
        <option value="{{ $c->id }}" @selected(request('kategori') == $c->id)>{{ $c->nama }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-4 col-md-auto"><button class="btn btn-kuning w-100">Cari</button></div>
</form>

<div class="row row-cols-2 row-cols-md-4 row-cols-lg-5 g-4">
  @forelse($books as $b)
    <div class="col">
      <div class="buku">
        <div class="sampul">
          @if($b->sampul)
            <img src="/sampul/{{ $b->id }}" alt="Sampul {{ $b->judul }}" loading="lazy">
          @else
            <div class="sampul-kosong" style="background:{{ ['#243B6B','#3F6B5E','#7A4B5C','#5B5F7A'][$b->id % 4] }}">
              <span>{{ $b->judul }}</span>
            </div>
          @endif
        </div>
        <div class="buku-info">
          <div class="buku-judul">{{ $b->judul }}</div>
          <div class="buku-meta mb-2">{{ $b->pengarang }}<br>{{ $b->category->nama }}</div>
          <span class="status {{ $b->jumlah_tersedia ? 'ada' : 'habis' }}">
            {{ $b->jumlah_tersedia ? "Tersedia ($b->jumlah_tersedia)" : 'Sedang dipinjam' }}
          </span>

          @if(auth()->user()->role === 'anggota' && $b->jumlah_tersedia > 0)
            <form method="post" action="/buku/{{ $b->id }}/ajukan" class="mt-3">
              @csrf <button class="btn btn-sm btn-garis w-100">Ajukan pinjam</button>
            </form>
          @endif

          @can('kelola')
            <div class="d-flex gap-3 mt-3 small">
              <a href="/buku/{{ $b->id }}/ubah">Ubah</a>
              <form method="post" action="/buku/{{ $b->id }}" onsubmit="return confirm('Hapus buku ini?')">
                @csrf @method('DELETE')
                <button class="btn btn-link btn-sm text-danger p-0">Hapus</button>
              </form>
            </div>
          @endcan
        </div>
      </div>
    </div>
  @empty
    <p class="text-muted">Belum ada buku yang cocok.</p>
  @endforelse
</div>
@endsection