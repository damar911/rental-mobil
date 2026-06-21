@extends('layouts.pelanggan')

@section('title', 'Login - CarShare')

@push('styles')
<style>
    /* =========================================
       1. GLOBAL WRAPPER (Full Screen Overlay)
       ========================================= */
    .login-wrapper {
        position: fixed;
        top: 0; 
        left: 0; 
        width: 100%; 
        height: 100vh;
        z-index: 999999 !important; /* Menutupi Navbar */
        
        background-color: #f8f9fa; /* Warna dasar terang */
        
        /* Pola Jalan Raya (Road Markings) */
        background-image: repeating-linear-gradient(
            to right,
            transparent,
            transparent 199px,
            rgba(13, 110, 253, 0.05) 200px
        );
        
        display: flex; 
        align-items: center; 
        justify-content: center; 
        padding: 20px;
        overflow: hidden; /* Agar animasi mobil tidak scroll */
    }

    /* =========================================
       2. ANIMASI BACKGROUND (MOBIL BERJALAN)
       ========================================= */
    .bg-car-animation {
        position: absolute;
        color: #0d6efd;
        opacity: 0.08; /* Samar-samar di belakang */
        z-index: -1;
        pointer-events: none;
        filter: blur(2px);
    }
    .car-1 { top: 10%; left: -200px; font-size: 150px; animation: drive-right 25s linear infinite; }
    .car-2 { bottom: 15%; right: -200px; font-size: 100px; animation: drive-left 20s linear infinite; }
    
    @keyframes drive-right { 0% { transform: translateX(-250px); } 100% { transform: translateX(120vw); } }
    @keyframes drive-left { 0% { transform: translateX(0) scaleX(-1); } 100% { transform: translateX(-120vw) scaleX(-1); } }

    /* =========================================
       3. LOGIN BOX (SPLIT SCREEN)
       ========================================= */
    .login-box {
        background: white;
        width: 100%;
        max-width: 900px; /* Lebih lebar untuk 2 kolom */
        border-radius: 20px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        display: flex;
        overflow: hidden;
        animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
        z-index: 10;
    }

    /* KOLOM KIRI (BIRU) */
    .left-panel {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        width: 45%;
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        color: white;
        position: relative;
        overflow: hidden;
    }

    /* KOLOM KANAN (PUTIH - FORM) */
    .right-panel {
        width: 55%;
        padding: 50px 40px;
        background: #fff;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    /* Responsif untuk HP (Panel kiri hilang) */
    @media (max-width: 768px) {
        .login-box { max-width: 450px; }
        .left-panel { display: none; }
        .right-panel { width: 100%; padding: 30px; }
    }

    /* =========================================
       4. ANIMASI DEKORASI DI PANEL BIRU
       ========================================= */
    .floating-icon {
        position: absolute;
        color: rgba(255, 255, 255, 0.15);
        pointer-events: none;
    }
    .icon-key { top: 15%; right: 15%; font-size: 80px; animation: float 6s ease-in-out infinite; }
    .icon-map { bottom: 15%; left: 10%; font-size: 100px; animation: float 8s ease-in-out infinite 1s; }
    .icon-car-main { top: 50%; left: 50%; transform: translate(-50%, -50%); font-size: 180px; opacity: 0.1; }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
    }
    @keyframes slideUp {
        from { transform: translateY(50px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    /* =========================================
       5. FORM STYLING
       ========================================= */
    .form-control-custom {
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        padding: 12px 15px;
        font-size: 14px;
        transition: all 0.3s;
    }
    .form-control-custom:focus {
        background-color: #fff;
        border-color: #0d6efd;
        box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
    }
    .input-group-text {
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
        border-right: none;
        border-radius: 10px 0 0 10px;
        color: #6c757d;
    }
    .input-with-icon {
        border-left: none;
        border-radius: 0 10px 10px 0 !important;
    }
</style>
@endpush

@section('content')

<div class="login-wrapper">

    {{-- A. BACKGROUND ANIMATION (Mobil Berjalan di Background Luar) --}}
    <i class="fas fa-car-side bg-car-animation car-1"></i>
    <i class="fas fa-shuttle-van bg-car-animation car-2"></i>

    {{-- B. LOGIN CARD (SPLIT SCREEN) --}}
    <div class="login-box">
        
        {{-- KOLOM KIRI (Info & Dekorasi Biru) --}}
        <div class="left-panel">
            {{-- Dekorasi Animasi Floating --}}
            <i class="fas fa-key floating-icon icon-key"></i>
            <i class="fas fa-map-marked-alt floating-icon icon-map"></i>
            <i class="fas fa-car floating-icon icon-car-main"></i>

            {{-- Konten Teks --}}
            <div style="position: relative; z-index: 2;">
                <h2 class="fw-bold mb-3">Selamat Datang Kembali!</h2>
                <p class="mb-4" style="opacity: 0.9; line-height: 1.6;">
                    Login untuk mengakses ribuan armada siap pakai dan nikmati perjalanan nyaman bersama <strong>carShare</strong>.
                </p>
                <div class="d-flex align-items-center mt-4">
                    <div class="bg-white bg-opacity-25 rounded-circle p-2 me-3">
                        <i class="fas fa-headset text-white"></i>
                    </div>
                    <div>
                        <small class="d-block text-white-50">Butuh Bantuan?</small>
                        <span class="fw-bold">0812-6060-9090</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN (Form Login Putih) --}}
        <div class="right-panel">
            
            {{-- Logo Header Mobile / Desktop --}}
            <div class="mb-4 text-center text-md-start">
                <a href="{{ route('home') }}" class="text-decoration-none">
                    <h3 class="fw-bold text-primary">
                        <i class="fas fa-car me-2"></i>carShare
                    </h3>
                </a>
                <p class="text-muted small mt-2">Masuk ke akun Anda</p>
            </div>

            {{-- ALERT ERROR --}}
            @if(session('error'))
                <div class="alert alert-danger py-2 small rounded-3 mb-3">
                    <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
                </div>
            @endif

            {{-- FORM --}}
            <form action="{{ route('pelanggan.login') }}" method="POST">
                @csrf
                
                {{-- Input Email --}}
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control form-control-custom input-with-icon" placeholder="@gmail.com" required>
                    </div>
                </div>

                {{-- Input Password --}}
                <div class="mb-4">
                    <label class="form-label small fw-bold text-secondary">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" id="passwordInput" class="form-control form-control-custom input-with-icon" placeholder="••••••••" required>
                        <button type="button" class="btn btn-link text-decoration-none" style="position: absolute; right: 10px; z-index: 100; top: 5px; color: #aaa;" onclick="togglePassword()">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                {{-- Tombol Login --}}
                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-pill shadow-sm mb-4">
                    LOGIN SEKARANG <i class="fas fa-arrow-right ms-2"></i>
                </button>

                {{-- Link Register --}}
                <div class="text-center">
                    <p class="small text-muted mb-3">
                        Belum punya akun? 
                        <a href="{{ route('pelanggan.register.form') }}" class="fw-bold text-primary text-decoration-none">Daftar Sekarang</a>
                    </p>
                    <div class="border-top pt-3 mt-3">
                        <a href="{{ route('home') }}" class="small text-secondary text-decoration-none">
                            <i class="fas fa-long-arrow-alt-left me-1"></i> Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById('passwordInput');
        const toggleIcon = document.getElementById('toggleIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }
</script>

@endsection