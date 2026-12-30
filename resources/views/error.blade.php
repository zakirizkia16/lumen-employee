@extends('layout')
@section('title', 'Terjadi Kesalahan')
@section('content')
<section class="panel form-panel"><h1>Terjadi kesalahan</h1><p>{{ $message }}</p><a class="btn btn-primary" href="/employees">Kembali ke daftar</a></section>
@endsection
