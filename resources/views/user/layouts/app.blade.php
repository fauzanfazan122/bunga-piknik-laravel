<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Bunga Piknik' }} | Bunga Piknik</title>
    <link rel="icon" type="image/png" href="{{ asset('images/bunga_piknik_logo.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/user.css') }}">
    @yield('css')
</head>

<body>
    <header class="position-sticky top-0 z-3">
        <nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
            <div class="container-fluid px-3 px-lg-4">
                <a class="navbar-brand text-primary fw-bold" href="{{ route('home') }}">Bunga Piknik</a>

                <div class="d-flex align-items-center gap-2 order-lg-3">
                    @if (Auth::check() && Auth::user()->role === 'pelanggan')
                        <a href="{{ route('keranjang.index') }}" class="btn btn-outline-primary position-relative"
                            aria-label="Keranjang belanja">
                            <i class="bi bi-cart3"></i>
                            @if (count(session('cart', [])) > 0)
                                <span
                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-bg-danger">
                                    {{ count(session('cart', [])) }}
                                </span>
                            @endif
                        </a>
                    @endif
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                        aria-controls="navbarNav" aria-expanded="false" aria-label="Buka navigasi">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                </div>

                <div class="collapse navbar-collapse order-lg-2" id="navbarNav">
                    <ul class="navbar-nav me-auto mb-3 mb-lg-0">
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                                href="{{ route('home') }}">Beranda</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('produk*') ? 'active' : '' }}"
                                href="{{ route('produk') }}">Katalog</a></li>
                        @if (Auth::check() && Auth::user()->role === 'pelanggan')
                            <li class="nav-item"><a
                                    class="nav-link {{ request()->routeIs('ai.index') ? 'active' : '' }}"
                                    href="{{ route('ai.index') }}"><i class="bi bi-stars me-1"></i>Tanya AI</a></li>
                            <li class="nav-item"><a
                                    class="nav-link {{ request()->routeIs('riwayat', 'pesanan.*') ? 'active' : '' }}"
                                    href="{{ Auth::check() && Auth::user()->role === 'pelanggan' ? route('riwayat') : route('login') }}">Riwayat</a>
                            </li>
                        @endif

                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}"
                                href="{{ route('tentang') }}">Tentang Kami</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}"
                                href="{{ route('kontak') }}">Bantuan</a></li>
                    </ul>

                    <form action="{{ route('produk') }}" method="GET" class="d-flex me-lg-3 mb-3 mb-lg-0"
                        role="search">
                        <input class="form-control" type="search" name="cari" value="{{ request('cari') }}"
                            placeholder="Cari bunga..." aria-label="Cari produk">
                    </form>

                    @if (Auth::check() && Auth::user()->role === 'pelanggan')
                        <div class="dropdown">
                            <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <span
                                    class="user-avatar me-1">{{ mb_strtoupper(mb_substr(Auth::user()->nama, 0, 1)) }}</span>
                                {{ explode(' ', trim(Auth::user()->nama))[0] }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('profil.edit') }}"><i
                                            class="bi bi-person me-2"></i>Profil Saya</a></li>
                                <li><a class="dropdown-item" href="{{ route('riwayat') }}"><i
                                            class="bi bi-receipt me-2"></i>Riwayat Pesanan</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger"><i
                                                class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @elseif (Auth::check() && Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">Panel Admin</a>
                    @else
                        <a class="btn btn-outline-primary me-2" href="{{ route('login') }}">Masuk</a>
                        <a class="btn btn-primary" href="{{ route('register') }}">Daftar</a>
                    @endif
                </div>
            </div>
        </nav>
    </header>

    <main class="container-fluid p-3 p-lg-4 min-vh-100">

        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif
        @if ($errors->has('keranjang'))
            <div class="alert alert-danger" role="alert">{{ $errors->first('keranjang') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="site-footer mt-5">
        <div class="container py-4">
            <div class="row g-4 pb-4">
                <div class="col-lg-6">
                    <a href="{{ route('home') }}" class="site-footer-brand"><span class="site-footer-mark"><img
                                src="{{ asset('images/bunga_piknik_logo.png') }}" alt=""></span><span>Bunga
                            Piknik</span></a>
                    <p class="site-footer-description mt-3 mb-0">Rangkaian bunga dan pilihan bouquet untuk hadiah,
                        perayaan, dan momen yang ingin dikenang.</p>
                </div>
                <div class="col-4 col-lg-2">
                    <h2 class="site-footer-heading">Jelajahi</h2>
                    <ul class="site-footer-links list-unstyled mb-0">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('produk') }}">Katalog bunga</a></li>
                        <li><a href="{{ route('produk', ['jenis' => 'penyewaan']) }}">Pilihan sewa</a></li>
                        <li><a href="{{ route('tentang') }}">Tentang kami</a></li>
                    </ul>
                </div>
                <div class="col-4 col-lg-2">
                    <h2 class="site-footer-heading">Bantuan</h2>
                    <ul class="site-footer-links list-unstyled mb-0">
                        <li><a href="{{ route('kontak') }}">Hubungi kami</a></li>
                        <li><a
                                href="{{ Auth::check() && Auth::user()->role === 'pelanggan' ? route('riwayat') : route('login') }}">Riwayat
                                pesanan</a></li>
                    </ul>
                </div>
                <div class="col-4 col-lg-2">
                    <h2 class="site-footer-heading">Media Sosial</h2>
                    <ul class="site-footer-links list-unstyled mb-0">
                        <li>
                            <a href="https://www.instagram.com/bungapiknik/" target="_blank"
                                rel="noopener noreferrer"><i class="bi bi-instagram me-1">
                                </i>Instagram
                            </a>
                        </li>
                        <li>
                            <a href="https://wa.me/6285185240476" target="_blank" rel="noopener noreferrer"><i
                                    class="bi bi-whatsapp me-1"></i>WhatsApp
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="site-footer-bottom d-flex flex-column flex-md-row justify-content-between gap-2 pt-3">
                <span>©
                    {{ now()->year }} Bunga Piknik - Fauzan IT Squad
                </span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    @yield('js')
</body>

</html>
