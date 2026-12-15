@extends('layout')
@section('isi')
<h1>Selamat datang, {{ auth()->user()->name }}!</h1>
<p>Anda masuk sebagai {{ auth()->user()->role }}.</p>
@endsection