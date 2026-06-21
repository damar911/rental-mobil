<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Pelanggan')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        html { scroll-behavior: smooth; }
        
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        main {
            flex: 1;
            margin-top: 0 !important;
            padding-top: 0 !important;
            padding-bottom: 0 !important;
        }

        /* --- LOGO BRAND DENGAN BORDER TIPIS SAAT SCROLL --- */
        .text-car-bold {
            color: #ffffff !important;
            transition: all 0.3s ease;
        }

        .navbar.scrolled .text-car-bold {
            color: #ffffff !important;
            -webkit-text-stroke: 0.5px #333; 
        }

        /* --- TOMBOL LOGIN & REGISTER --- */
        .btn-login-custom {
            color: #ffffff !important;
            border: 2px solid #ffffff !important;
            border-radius: 50px;
            padding: 8px 25px !important;
            transition: all 0.3s ease;
            text-shadow: 0 1px 3px rgba(0,0,0,0.5);
        }

        /* PERBAIKAN: Border & Teks Hitam saat Scroll */
        .navbar.scrolled .btn-login-custom {
            color: #333 !important; 
            border-color: #333 !important; 
            text-shadow: none;
        }

        .btn-login-custom:hover {
            background-color: #ffffff;
            color: #333 !important;
        }

        /* PERBAIKAN REGISTER: Transparan saat di atas, Silver-Putih saat Scroll */
        .btn-register-custom {
            background-color: transparent !important;
            color: #ffffff !important;
            border: 2px solid #ffffff !important;
            border-radius: 50px;
            padding: 8px 25px !important;
            font-weight: bold;
            transition: all 0.3s ease;
            text-shadow: 0 1px 3px rgba(0,0,0,0.5);
        }

        /* PERBAIKAN: Background Silver mendekati putih dan border hitam saat scroll */
        .navbar.scrolled .btn-register-custom {
            background-color: #f5f5f5 !important;
            color: #333 !important;
            border-color: #333 !important; 
            text-shadow: none;
        }

        /* --- NAVBAR --- */
        .navbar {
            position: fixed; top: 0; left: 0; width: 100%; 
            z-index: 99999 !important; transition: all 0.3s ease; padding: 20px 0;
        }

        .navbar-transparent { background-color: transparent; }
        .navbar.scrolled {
            background-color: #ffffff; box-shadow: 0 4px 12px rgba(0,0,0,0.1); padding: 15px 0;
        }

        .navbar-transparent .navbar-brand, 
        .navbar-transparent .nav-link,
        .navbar-transparent .user-greeting {
            color: #fff !important; text-shadow: 0 1px 3px rgba(0,0,0,0.5);
        }

        .navbar.scrolled .navbar-brand, 
        .navbar.scrolled .nav-link,
        .navbar.scrolled .user-greeting {
            color: #333 !important; text-shadow: none;
        }

        .navbar.scrolled .nav-link:hover { color: #0d6efd !important; }

        /* --- ANIMASI CITYSCAPE GLOBAL --- */
        .city-animation-wrapper {
            position: relative;
            width: 100%;
            height: 300px; 
            background-color: #0b1d37; 
            overflow: hidden;
            margin-bottom: 0 !important; 
            padding-bottom: 0 !important;
            display: block;
        }

        .city-bg {
            position: absolute;
            bottom: -5px; 
            left: 0;
            width: 200%;
            height: 100%;
            
            background-repeat: repeat-x;
            background-size: auto 100%; 
            z-index: 1;
            opacity: 1;
        }

        .moving-car {
            position: absolute;
            bottom: -40px; 
            left: -250px;
            width: 180px; 
            z-index: 10;
            filter: drop-shadow(2px 4px 6px rgba(0,0,0,0.5));
            animation: carMove 12s linear infinite;
        }

        @keyframes carMove {
            0% { transform: translateX(0); }
            100% { transform: translateX(calc(100vw + 500px)); }
        }

        /* --- STYLING FOOTER INTERAKTIF --- */
        .footer-links a {
            color: #bfdbfe;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }
        .footer-links a:hover {
            color: #ffffff;
            transform: translateX(5px);
        }
        .social-btn {
            width: 40px; height: 40px;
            background-color: rgba(255, 255, 255, 0.05);
            color: #ffffff; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            text-decoration: none; transition: all 0.3s ease;
        }
        .social-btn:hover {
            background-color: #0d6efd; transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.4); color: #ffffff;
        }

        /* --- CSS Global --- */
        .card-mobil {
            border: 1px solid #eaeaea; border-radius: 15px; background: #fff;
            transition: all 0.3s ease; box-shadow: 0 5px 15px rgba(0,0,0,0.03); 
        }
        .card-mobil:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .card-img-wrapper { position: relative; padding: 15px; }
        .card-img-top { border-radius: 10px; height: 180px; object-fit: cover; }
        .badge-status {
            position: absolute; top: 25px; right: 25px; color: white; 
            font-size: 0.75rem; padding: 5px 12px; border-radius: 20px; font-weight: 600;
        }
        .price-tag { color: #0d6efd; font-weight: 700; font-size: 1.25rem; }
        .section-title-line { width: 50px; height: 4px; background: #0d6efd; margin: 15px auto; border-radius: 2px; }
        
        /* CSS TAMBAHAN AGAR TOMBOL LOGIN SEWA TERLIHAT */
        .btn-sewa-custom {
            background-color: #0d6efd;
            color: white !important;
            border-radius: 50px;
            padding: 10px 20px;
            text-decoration: none;
            font-weight: bold;
            display: block;
            text-align: center;
            transition: all 0.3s ease;
        }
        .btn-sewa-custom:hover {
            background-color: #0b5ed7;
            transform: scale(1.02);
        }

        /* --- POP-UP CUSTOMER SERVICE (CS) --- */
        .cs-floating-button {
            position: fixed;
            bottom: 30px; /* Jarak dari bawah layar */
            right: 30px;  /* Jarak dari kanan layar */
            z-index: 999999; /* Agar selalu di depan elemen lain */
            display: flex;
            align-items: flex-end;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .cs-floating-button:hover {
            transform: translateY(-5px);
        }

        .cs-image-wrapper {
            position: relative;
            width: 200px; /* Ukuran gambar CS */
        }

        .cs-image-wrapper img {
            width: 100%;
            filter: drop-shadow(2px 4px 8px rgba(0,0,0,0.3));
            animation: bounceCS 3s infinite ease-in-out; /* Animasi bergerak diam */
        }

        /* Bubble Chat di samping gambar */
        .cs-bubble-chat {
            background-color: #ffffff;
            color: #333;
            padding: 12px 20px;
            border-radius: 15px 15px 0 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 60px;
            margin-right: -10px;
            white-space: nowrap;
            position: relative;
            border: 1px solid #eaeaea;
        }

        /* Ikon WA Hijau di Bubble */
        .wa-icon-badge {
            position: absolute;
            top: 0;
            right: 0;
            background: #25d366;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            border: 2px solid white;
        }

        /* Logika Animasi Bounce */
        @keyframes bounceCS {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        /* --- STYLE KHUSUS MODAL SYARAT KETENTUAN (NEW) --- */
        .modal-content-syarat {
            border-radius: 20px;
            border: none;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .modal-header-syarat {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            color: white;
            padding: 20px 30px;
            border-bottom: none;
        }
        .modal-body-syarat {
            padding: 30px;
            max-height: 400px;
            overflow-y: auto;
            background: #f8f9fa;
        }
        .syarat-list li {
            margin-bottom: 10px;
            position: relative;
            padding-left: 20px;
            color: #555;
        }
        .syarat-list li::before {
            content: "•";
            color: #0d6efd;
            font-weight: bold;
            position: absolute;
            left: 0;
        }
    </style>
    @stack('styles')
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-transparent navbar-dark" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                <i class="fas fa-car" style="color: #0d6efd !important;"></i>                 
                <span class="text-car-bold">car</span>               
                <span style="color: #0d6efd !important;">Share</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-3 align-items-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pelanggan.dashboard') ? 'active' : '' }}" href="{{ route('pelanggan.dashboard') }}">Dashboard</a>
                    </li>

                    @if(!request()->routeIs('pelanggan.sewa.all'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ request()->routeIs('pelanggan.dashboard') ? '#tentang-kami' : route('pelanggan.dashboard').'#tentang-kami' }}">Tentang</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ request()->routeIs('pelanggan.dashboard') ? '#daftar-mobil' : route('pelanggan.dashboard').'#daftar-mobil' }}">Sewa</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pelanggan.kontak') ? 'active' : '' }}" href="{{ route('pelanggan.kontak') }}">Kontak</a>
                        </li>
                    @endif
                    
                    @auth('pelanggan')
                        <li class="nav-item ms-3">
                            <span class="user-greeting fw-bold me-2">Halo, {{ Auth::guard('pelanggan')->user()->nama }}</span>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('pelanggan.logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-danger rounded-pill px-4">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item ms-2">
                            <a class="nav-link btn-login-custom" href="{{ route('pelanggan.login.form') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn-register-custom" href="{{ route('pelanggan.register.form') }}">Register</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    <main>
        @yield('content')
    </main>
    


    <a href="https://wa.me/62882005181671?text=Halo%20Min%20Car,%20saya%20butuh%20bantuan%20mengenai%20sewa%20mobil" 
    target="_blank" class="cs-floating-button">
    <div class="cs-bubble-chat">
        Butuh Bantuan?<br>Hubungi Kami!
        <div class="wa-icon-badge">
            <i class="fab fa-whatsapp"></i>
        </div>
        </div>
        <div class="cs-image-wrapper">
            <img src="/animasi/cs2.png" alt="CS CarShare">
        </div>
    </a>

    <footer style="background-color: #0b1d37; color: #dbeafe; padding-top: 60px; font-family: 'Poppins', sans-serif; margin-top: 0 !important;">
        <div class="container">
            <div class="row g-4 mb-5 text-start">
                <div class="col-lg-4 col-md-6">
                    <div class="mb-4">
                        <a class="navbar-brand fw-bold fs-3" href="{{ route('home') }}" style="text-decoration: none;">
                            <i class="fas fa-car" style="color: #0d6efd;"></i> 
                            <span style="color: #ffffff;">car</span><span style="color: #0d6efd;">Share</span>
                        </a>
                    </div>
                    <p class="text-white-50 lh-lg mb-4">
                        Solusi transportasi terpercaya untuk perjalanan bisnis maupun liburan keluarga Anda. Armada terawat, harga transparan, dan pelayanan 24 jam.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#" class="social-btn"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-btn"><i class="fab fa-twitter"></i></a>
                        {{-- IKON WA MENGARAH KE LINK WA ANDA --}}
                        <a href="https://wa.me/62882005181671?text=Halo%20Min%20Car,%20saya%20tertarik%20dengan%20layanan%20CarShare" target="_blank" class="social-btn"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>

                {{-- MENU UTAMA (UPDATE) --}}
                <div class="col-lg-2 col-md-6">
                    <h5 class="text-white fw-bold mb-4">Menu</h5>
                    <ul class="list-unstyled footer-links">
                        <li class="mb-2"><a href="{{ route('pelanggan.dashboard') }}">Beranda</a></li>
                        {{-- DAFTAR MOBIL MENGARAH KE HALAMAN SEWA --}}
                        <li class="mb-2"><a href="{{ route('pelanggan.sewa.all') }}">Daftar Mobil</a></li>
                        {{-- LAYANAN SCROLL KE BAGIAN LAYANAN DI DASHBOARD --}}
                        <li class="mb-2"><a href="{{ route('pelanggan.dashboard') }}#layanan-kami">Layanan</a></li>
                        {{-- SYARAT KETENTUAN MUNCUL POP UP --}}
                        <li class="mb-2"><a href="#" data-bs-toggle="modal" data-bs-target="#modalSyarat">Syarat & Ketentuan</a></li>
                    </ul>
                </div>

                {{-- LAYANAN (UPDATE: SEMUA KE KONTAK) --}}
                <div class="col-lg-2 col-md-6">
                    <h5 class="text-white fw-bold mb-4">Layanan</h5>
                    <ul class="list-unstyled footer-links">
                        <li class="mb-2"><a href="{{ route('pelanggan.kontak') }}">Sewa Harian</a></li>
                        <li class="mb-2"><a href="{{ route('pelanggan.kontak') }}">Sewa Bulanan</a></li>
                        <li class="mb-2"><a href="{{ route('pelanggan.kontak') }}">Antar Jemput Bandara</a></li>
                        <li class="mb-2"><a href="{{ route('pelanggan.kontak') }}">Wedding Car</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-6">
                    <h5 class="text-white fw-bold mb-4">Hubungi Kami</h5>
                    <ul class="list-unstyled">
                        <li class="d-flex align-items-start mb-3">
                            <i class="fas fa-map-marker-alt text-primary me-3 mt-1"></i>
                            <span>Jl. Anggur No. 1, Yogyakarta</span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class="fas fa-envelope text-primary me-3"></i>
                            <span>support@carshare.com</span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class="fas fa-phone-alt text-primary me-3"></i>
                            <span>+62 812-3456-7890</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div style="background-color: #081629; padding: 25px 0;">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start">
                        <p class="mb-0 text-white-50 small">© 2026 <strong>carShare</strong>. All Rights Reserved.</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                        <span class="text-white-50 small">Designed by CarShare Team</span>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    {{-- MODAL POP-UP SYARAT & KETENTUAN (NEW) --}}
    <div class="modal fade" id="modalSyarat" tabindex="-1" aria-labelledby="modalSyaratLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content modal-content-syarat">
                <div class="modal-header modal-header-syarat">
                    <h5 class="modal-title fw-bold" id="modalSyaratLabel"><i class="fas fa-file-contract me-2"></i>Syarat & Ketentuan Sewa</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body modal-body-syarat">
                    <p class="text-muted small mb-3">Mohon baca dengan seksama syarat dan ketentuan penyewaan di CarShare.</p>
                    <ul class="list-unstyled syarat-list">
                        <li>Penyewa wajib memiliki KTP asli dan SIM A yang masih berlaku.</li>
                        <li>Pembayaran sewa dilakukan di muka atau saat pengambilan kendaraan (sesuai kesepakatan).</li>
                        <li>Durasi sewa dihitung per 24 jam. Keterlambatan pengembalian lebih dari 2 jam akan dikenakan biaya tambahan 10% dari harga sewa.</li>
                        <li>Penyewa bertanggung jawab penuh atas kerusakan atau kehilangan kendaraan selama masa sewa (kecuali dicover asuransi).</li>
                        <li>Dilarang menggunakan kendaraan untuk tindak kejahatan atau balapan liar.</li>
                        <li>Penggunaan kendaraan hanya untuk wilayah yang telah disepakati.</li>
                        <li>CarShare berhak membatalkan sewa sepihak jika data penyewa dianggap tidak valid.</li>
                    </ul>
                </div>
                <div class="modal-footer border-0 bg-white">
                    <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Saya Mengerti</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const navbar = document.getElementById('mainNavbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled'); navbar.classList.remove('navbar-transparent', 'navbar-dark');
            } else {
                navbar.classList.remove('scrolled'); navbar.classList.add('navbar-transparent', 'navbar-dark');
            }
        });
    </script>
</body>
</html>