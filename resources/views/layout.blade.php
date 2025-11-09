<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Toko Buku Elegan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-navy: #214f82;
            --primary-navy-light: #3a6fa6;
            --bg-light-soft: #f4f6f9;
        }

        .navbar-custom {
            background-color: var(--primary-navy) !important;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .navbar-custom .nav-link {
            color: #ffffff !important;
            font-weight: 500;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
            border-bottom: 2px solid transparent;
        }

        .navbar-custom .nav-link:hover {
            color: #ffc107 !important;
            border-bottom: 2px solid #ffc107;
        }

        .navbar-brand {
             color: #ffffff !important;
             font-weight: 700;
             letter-spacing: 1px;
        }

        body.bg-soft {
            background-color: var(--bg-light-soft);
        }

        .container {
            padding-top: 2rem;
            padding-bottom: 2rem;
        }
    </style>
</head>
<body class="bg-soft">
    
    <nav class="navbar navbar-expand-lg navbar-custom mb-4 sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">📘 Toko Buku</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav ms-auto">
                    <a href="{{ route('books.index') }}" class="nav-link">Buku</a>
                    <a href="{{ route('authors.index') }}" class="nav-link">Penulis</a>
                    <a href="{{ route('categories.index') }}" class="nav-link">Kategori</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>