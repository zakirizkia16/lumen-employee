@extends('layout')
@section('title', 'Daftar Karyawan')
@section('content')
<div class="page-heading">
  <div><h1>Daftar Karyawan</h1><p class="muted">Kelola data karyawan dari REST API DummyJSON.</p></div>
  <a class="btn btn-primary" href="/employees/create">+ Tambah Data</a>
</div>
@if($flash) <div class="notice success" role="status">{{ $flash }}</div> @endif
<section class="panel">
  <div class="table-toolbar">
    <strong>{{ count($employees) }} karyawan</strong>
    <form method="get" action="/employees" class="search">
      <input class="form-control" name="q" value="{{ $q }}" placeholder="Cari nama atau email" aria-label="Cari karyawan">
      <button class="btn btn-light" type="submit">Cari</button>
      @if($q !== '') <a class="btn btn-light" href="/employees">Reset</a> @endif
    </form>
  </div>
  <div class="table-wrap">
    <table class="employee-table">
      <thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Usia</th><th>Action</th></tr></thead>
      <tbody>
        @forelse($employees as $employee)
        <tr>
          <td>{{ $employee['id'] }}</td>
          <td><strong>{{ $employee['firstName'] }} {{ $employee['lastName'] }}</strong></td>
          <td>{{ $employee['email'] }}</td>
          <td>{{ $employee['age'] }} tahun</td>
          <td><div class="actions">
            <a class="btn btn-light btn-sm" href="/employees/{{ $employee['id'] }}">View</a>
            <a class="btn btn-edit btn-sm" href="/employees/{{ $employee['id'] }}/edit">Edit</a>
            <form method="post" action="/employees/{{ $employee['id'] }}/delete" onsubmit="return confirm('Apakah yakin ingin menghapus data ini?')">
              <input type="hidden" name="_token" value="{{ $_SESSION['csrf'] }}">
              <button class="btn btn-delete btn-sm" type="submit">Delete</button>
            </form>
          </div></td>
        </tr>
        @empty
        <tr><td colspan="5" class="empty">Data tidak ditemukan.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection
