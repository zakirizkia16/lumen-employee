@extends('layout')
@section('title', 'Detail Karyawan')
@section('content')
<a class="back" href="/employees">← Kembali ke daftar</a>
<section class="panel form-panel">
<div class="page-heading"><div><h1>Detail Karyawan</h1><p class="muted">Informasi lengkap karyawan.</p></div><a href="/employees/{{ $employee['id'] }}/edit" class="btn btn-primary">Edit Data</a></div>
<dl class="details">
<dt>ID</dt><dd>{{ $employee['id'] }}</dd>
<dt>Nama</dt><dd>{{ $employee['firstName'] }} {{ $employee['lastName'] }}</dd>
<dt>Email</dt><dd>{{ $employee['email'] }}</dd>
<dt>Usia</dt><dd>{{ $employee['age'] }} tahun</dd>
</dl>
</section>
@endsection
