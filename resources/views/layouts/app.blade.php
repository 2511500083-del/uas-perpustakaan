<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('buku.index') }}">
                Perpustakaan
            </a>

            @auth
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('buku.index') }}"
                    class="nav-link text-white">
                        Daftar Buku
                    </a>

                    <a href="{{ route('buku.create') }}"
                    class="nav-link text-white">
                        Tambah Buku
                    </a>

                    <span class="text-white">
                        {{ auth()->user()->name }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-light btn-sm">
                            Logout
                        </button>
                    </form>
                </div>
            @endauth
        </div>
    </nav>


    <main class="container py-4">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
