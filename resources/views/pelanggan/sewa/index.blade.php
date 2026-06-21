<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Pelanggan')</title>
    
    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Google Font (Poppins) biar estetik --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    {{-- PENTING: Tambahkan CSRF Token di meta tag --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        /* --- HERO SECTION STYLE --- */
        .hero-header {
            position: relative;
            /* GANTI URL GAMBAR DI BAWAH INI DENGAN GAMBAR MOBIL MU */
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.5)), url('https://images.unsplash.com/photo-1493238792015-164e8502561c?q=80&w=1470&auto=format&fit=crop'); 
            background-size: cover;
            background-position: center;
            color: white;
            padding-bottom: 8rem; /* Memberi ruang agar konten tidak tertutup wave */
            margin-bottom: 2rem;
        }

        /* Navbar Transparan */
        .navbar-transparent {
            background-color: transparent !important;
            transition: 0.3s;
        }

        /* Wave Effect di Bawah Header */
        .custom-shape-divider-bottom {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            overflow: hidden;
            line-height: 0;
            transform: rotate(180deg);
        }
        .custom-shape-divider-bottom svg {
            position: relative;
            display: block;
            width: calc(100% + 1.3px);
            height: 100px;
        }
        .custom-shape-divider-bottom .shape-fill {
            fill: #FFFFFF; /* Warna putih menyatu dengan body */
        }
        
        /* Style tambahan untuk dropdown language agar rapi */
        .lang-dropdown .dropdown-menu {
            min-width: 120px;
        }
    </style>
    @stack('styles')
</head>

<body class="d-flex flex-column min-vh-100">

    {{-- WRAPPER HEADER (Navbar + Hero Content) --}}
    <header class="hero-header">
        
        {{-- Navbar --}}
        <nav class="navbar navbar-expand-lg navbar-dark navbar-transparent pt-3">
            <div class="container">
                <a class="navbar-brand fw-bold fs-4" href="{{ route('pelanggan.dashboard') }}">
                    <i class="bi bi-car-front-fill me-2"></i>Rental Mobil
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto gap-2 align-items-center">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pelanggan.dashboard') ? 'active' : '' }}"
                                href="{{ route('pelanggan.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pelanggan.sewa.index') ? 'active' : '' }}"
                                href="{{ route('pelanggan.sewa.index') }}">Sewa</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pelanggan.kontak') ? 'active' : '' }}"
                                href="{{ route('pelanggan.kontak') }}">Kontak</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pelanggan.tentang') ? 'active' : '' }}"
                                href="{{ route('pelanggan.tentang') }}">Tentang Kami</a>
                        </li>

                        {{-- Pengecekan guard pelanggan --}}
                        @php
                            $isPelangganLoggedIn = Auth::guard('pelanggan')->check();
                        @endphp

                        @if (!$isPelangganLoggedIn)
                            <li class="nav-item ms-lg-2">
                                <a class="btn btn-outline-light rounded-pill px-4" href="{{ route('pelanggan.login.form') }}">Login</a>
                            </li>
                            <li class="nav-item">
                                <a class="btn btn-light text-primary rounded-pill px-4" href="{{ route('pelanggan.register.form') }}">Register</a>
                            </li>
                        @else
                            <li class="nav-item dropdown ms-lg-3">
                                <a class="nav-link dropdown-toggle btn btn-outline-light border-0" href="#" role="button" data-bs-toggle="dropdown">
                                    Halo, {{ Auth::guard('pelanggan')->user()->nama ?? 'User' }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end shadow">
                                    <li>
                                        {{-- Form Logout --}}
                                        <form method="POST" action="{{ route('pelanggan.logout') }}" id="logoutForm">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger"
                                                onclick="return confirm('Yakin ingin logout?')">
                                                <i class="bi bi-box-arrow-right"></i> Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        @endif

                        {{-- === FITUR BARU: Ikon Globe Bahasa === --}}
                        {{-- Ditaruh setelah logika Login/Register agar posisinya paling kanan --}}
                        <li class="nav-item dropdown lang-dropdown ms-lg-2 border-start ps-lg-3 border-secondary">
                            <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-globe2 fs-5"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center justify-content-between active" href="#">
                                        <span>Indonesia</span> <span class="fs-6">🇮🇩</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center justify-content-between" href="#">
                                        <span>English</span> <span class="fs-6">🇬🇧</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        {{-- === AKHIR FITUR BARU === --}}

                    </ul>
                </div>
            </div>
        </nav>

        {{-- Hero Content (Teks Besar di Tengah) --}}
        @if(request()->routeIs('pelanggan.dashboard') || request()->is('/')) 
        <div class="container h-100 d-flex align-items-center justify-content-center text-center mt-5 pt-4">
            <div style="max-width: 800px; z-index: 2;">
                <h1 class="display-4 fw-bold mb-3">Sewa Mobil Impian Anda</h1>
                <p class="lead mb-4 opacity-75">Perjalanan nyaman, harga aman, pelayanan terdepan. Temukan mobil terbaik untuk kebutuhan Anda sekarang.</p>
                <a href="{{ route('pelanggan.sewa.index') }}" class="btn btn-light text-primary fw-bold rounded-pill px-5 py-3 shadow-lg hover-scale">
                    Lihat Pilihan Mobil <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
        @endif

        {{-- SVG Wave (Lengkungan Bawah) --}}
        <div class="custom-shape-divider-bottom">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
            </svg>
        </div>

    </header>

    {{-- Konten Utama --}}
    <main class="container my-4">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-dark text-white text-center py-5 mt-auto">
        <div class="container">
            <h5 class="fw-bold mb-3">Rental Mobil</h5>
            <div class="mb-4">
                <a href="{{ route('pelanggan.kontak') }}" class="text-white text-decoration-none me-3 opacity-75 hover-opacity">Hubungi Kami</a>
                <a href="{{ route('pelanggan.tentang') }}" class="text-white text-decoration-none opacity-75 hover-opacity">Tentang Kami</a>
            </div>
            <div class="mb-4">
                <a href="#" class="text-white me-3 fs-5"><i class="bi bi-facebook"></i></a>
                <a href="#" class="text-white me-3 fs-5"><i class="bi bi-twitter"></i></a>
                <a href="#" class="text-white fs-5"><i class="bi bi-instagram"></i></a>
            </div>
            <p class="mb-0 opacity-50 small">&copy; {{ date('Y') }} Rental Mobil. All rights reserved.</p>
        </div>
    </footer>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const token = document.querySelector('meta[name="csrf-token"]').content;
            
            if (window.jQuery) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': token
                    }
                });
            }
        });
    </script>

</body>
</html>