@extends('layout')
@section('title', $editing ? 'Edit Data' : 'Tambah Data')
@section('content')
<a class="back" href="/employees">← Kembali ke daftar</a>
<section class="panel form-panel">
<h1>{{ $editing ? 'Edit Data' : 'Tambah Data' }}</h1>
<p class="muted">Lengkapi informasi karyawan di bawah ini.</p>
@if($errors)
<div class="notice danger" role="alert"><ul>@foreach($errors as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
<form method="post" action="{{ $editing ? '/employees/' . $employee['id'] . '/update' : '/employees' }}">
<input type="hidden" name="_token" value="{{ $_SESSION['csrf'] }}">
<div class="field-grid">
<div><label for="firstName">Nama depan</label><input class="form-control" id="firstName" name="firstName" maxlength="80" value="{{ $employee['firstName'] ?? '' }}" required></div>
<div><label for="lastName">Nama belakang</label><input class="form-control" id="lastName" name="lastName" maxlength="80" value="{{ $employee['lastName'] ?? '' }}" required></div>
<div><label for="email">Email</label><input class="form-control" id="email" name="email" type="email" maxlength="150" value="{{ $employee['email'] ?? '' }}" required></div>
<div><label for="age">Usia</label><input class="form-control" id="age" name="age" type="number" min="18" max="100" value="{{ $employee['age'] ?? '' }}" required></div>
</div>
<div class="form-actions"><a class="btn btn-light" href="/employees">Batal</a><button class="btn btn-primary" type="submit">{{ $editing ? 'Save Edit' : 'Submit' }}</button></div>
</form>
</section>
@endsection
