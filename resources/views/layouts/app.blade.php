<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure E-Commerce Lab - Tugas Akhir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('products.index') }}">🛒 Secure E-Commerce Lab</a>
            <div class="collapse navbar-collapse justify-content-end">
                <ul class="navbar-nav align-items-center">
                    @auth
                        <li class="nav-item">
                            @if(Auth::user()->role === 'admin')
                                <span class="badge bg-danger me-2">ADMIN MODE</span>
                            @else
                                <span class="badge bg-success me-2">PEMBELI</span>
                            @endif
                        </li>
                        <li class="nav-item">
                            <span class="nav-link text-white me-2">Halo, {{ Auth::user()->name }}</span>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger px-3 text-white">Keluar</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link text-white fw-semibold me-2" href="{{ route('login') }}">🛒 Login Pembeli</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-sm btn-outline-warning text-warning fw-bold px-3 component-btn" href="{{ route('admin.login') }}">🔒 Login Admin</a>
                        </li>
                        <li class="nav-item ms-2">
                            <a class="nav-link text-white-50" href="{{ route('register') }}">Daftar</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <footer class="text-center py-4 my-5 border-top text-muted small">
        &copy; 2026 Proyek Tugas Akhir - Jurusan Teknologi Informasi Politeknik Negeri Padang [cite: 8]
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>