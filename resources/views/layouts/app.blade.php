<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') - {{ config('app.name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('buku.index') }}">{{ config('app.name') }}</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    @guest
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Daftar</a></li>
                    @endguest

                    @auth
                        @if (auth()->user()->adalahAdmin())
                            <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('kategori.index') }}">Kategori</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.pesanan.index') }}">Kelola Pesanan</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('laporan.index') }}">Laporan</a></li>
                        @endif
                        <li class="nav-item"><a class="nav-link" href="{{ route('keranjang.index') }}">Keranjang <span class="badge text-bg-warning">{{ auth()->user()->keranjang()->sum('jumlah') }}</span></a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('pesanan.index') }}">Pesanan Saya</a></li>
                        <li class="nav-item"><a class="nav-link me-lg-2" href="{{ route('profil.edit') }}">Halo, {{ auth()->user()->name }}</a></li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-light">Logout</button>
                            </form>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        @if (session('sukses'))
            <div class="alert alert-success" role="alert">{{ session('sukses') }}</div>
        @endif

        @if (session('gagal'))
            <div class="alert alert-danger" role="alert">{{ session('gagal') }}</div>
        @endif

        @yield('isi')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
    @stack('skrip')
</body>
</html>
