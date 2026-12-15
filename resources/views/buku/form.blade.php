@extends('layout')
@section('isi')
<h1>{{ $book->exists ? 'Ubah' : 'Tambah' }} Buku</h1>
@if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
<form method="post" enctype="multipart/form-data" action="{{ $book->exists ? "/buku/$book->id" : '/buku' }}" style="max-width:480px">
  @csrf @if($book->exists) @method('PUT') @endif
  @foreach(['kode'=>'Kode buku','judul'=>'Judul','pengarang'=>'Pengarang','penerbit'=>'Penerbit','tahun'=>'Tahun','jumlah_eksemplar'=>'Jumlah eksemplar'] as $f => $label)
    <label class="form-label">{{ $label }}</label>
    <input name="{{ $f }}" value="{{ old($f, $book->$f) }}" class="form-control mb-2">
  @endforeach
  <label class="form-label">Kategori</label>
  <select name="category_id" class="form-select mb-3">
    @foreach($categories as $c)
      <option value="{{ $c->id }}" @selected(old('category_id', $book->category_id) == $c->id)>{{ $c->nama }}</option>
    @endforeach
  </select>
  <label class="form-label">Sampul buku</label>
    @if($book->sampul)
    <img src="/sampul/{{ $book->id }}" height="90" class="d-block mb-2 rounded border">
    @endif
    <input type="file" name="sampul" accept="image/png,image/jpeg,image/webp" class="form-control">
    <div class="form-text mb-3">JPG, PNG, atau WebP, maksimal 2 MB. Kosongkan jika tidak diganti.</div>
  <button class="btn btn-kuning">Simpan</button>
</form>
@endsection