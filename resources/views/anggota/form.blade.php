@extends('layout')
@section('isi')
<h1>{{ $member->exists ? 'Ubah' : 'Tambah' }} Anggota</h1>
@if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
<form method="post" action="{{ $member->exists ? "/anggota/$member->id" : '/anggota' }}" style="max-width:480px">
  @csrf @if($member->exists) @method('PUT') @endif
  @foreach(['nomor_anggota'=>'Nomor anggota','nama'=>'Nama','kelas'=>'Kelas/jabatan','kontak'=>'Kontak'] as $f => $label)
    <label class="form-label">{{ $label }}</label>
    <input name="{{ $f }}" value="{{ old($f, $member->$f) }}" class="form-control mb-2">
  @endforeach
  <select name="status" class="form-select mb-3">
    <option value="aktif">aktif</option>
    <option value="nonaktif" @selected(old('status', $member->status) === 'nonaktif')>nonaktif</option>
  </select>
  <button class="btn btn-kuning">Simpan</button>
</form>
@endsection