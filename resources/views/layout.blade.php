<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Employee Management')</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="/employees"><span class="brand-icon">E</span> Employee Management</a>
  @if(!empty($_SESSION['user']))
  <div class="top-actions">
    <span class="user-name">{{ $_SESSION['user'] }}</span>
    <form method="post" action="/logout"><input type="hidden" name="_token" value="{{ $_SESSION['csrf'] }}"><button class="btn btn-light" type="submit">Logout</button></form>
  </div>
  @endif
</header>
<main class="page">@yield('content')</main>
<footer>Employee Management · Praktikum Lumen REST API</footer>
</body>
</html>
