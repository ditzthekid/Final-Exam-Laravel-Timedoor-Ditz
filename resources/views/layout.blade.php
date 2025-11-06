<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>toko buku</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
      <a class="navbar-brand" href="{{ route('home') }}">Toko Buku</a>
      <div class="navbar-nav">
        <a href="{{ route('books.index') }}" class="nav-link">Buku</a>
        <a href="{{ route('authors.index') }}" class="nav-link">Authors</a>
        <a href="{{ route('categories.index') }}" class="nav-link">Categories</a>
      </div>
    </div>
  </nav>

  <div class="container">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
  </div>
</body>
</html>
