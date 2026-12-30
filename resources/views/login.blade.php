@extends('layout')
@section('title', 'Login | Employee Management')
@section('content')
<section class="panel login-panel">
  <h1>Masuk</h1>
  <p class="muted">Masuk untuk mengelola data karyawan.</p>
  @if(!empty($error)) <div class="notice danger" role="alert">{{ $error }}</div> @endif
  <form action="/login" method="post">
    <input type="hidden" name="_token" value="{{ $_SESSION['csrf'] }}">
    <label for="username">Username</label>
    <input class="form-control" id="username" name="username" autocomplete="username" required>
    <label for="password">Password</label>
    <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required>
    <button class="btn btn-primary full" type="submit">Login</button>
  </form>
</section>
@endsection
