@extends('layouts.pelanggan')

@section('title', 'Register - CarShare')

@push('styles')
<style>
    /* =========================================
       1. GLOBAL WRAPPER (Theme: Jalan Raya)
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
    .car-2 { bottom: 10%; right: -200px; font-size: 100px; animation: drive-left 20s linear infinite; }
    
    @keyframes drive-right { 0% { transform: translateX(-250px); } 100% { transform: translateX(120vw); } }
    @keyframes drive-left { 0% { transform: translateX(0) scaleX(-1); } 100% { transform: translateX(-120vw) scaleX(-1); } }

    /* =========================================
       3. CARD DESIGN
       ========================================= */
    .login-card {
        background: white;
        width: 100%;
        max-width: 700px; /* Sedikit diperlebar agar lega */
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.1); /* Shadow lebih soft */
        text-align: center;
        position: relative;
        animation: slideUp 0.5s ease-out;
        
        /* Scrollbar jika layar kependekan */
        max-height: 90vh; 
        overflow-y: auto;
    }

    /* Scrollbar Styling */
    .login-card::-webkit-scrollbar { width: 6px; }
    .login-card::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
    .login-card::-webkit-scrollbar-thumb { background: #ccc; border-radius: 10px; }

    /* =========================================
       4. INPUT FIELD DESIGN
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

    /* Modal Z-Index Fix */
    .modal { z-index: 1000000 !important; } 
    .modal-backdrop { z-index: 999999 !important; }

    @keyframes slideUp {
        from { transform: translateY(50px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
</style>
@endpush

@section('content')

<div class="login-wrapper">

    {{-- A. ANIMASI BACKGROUND --}}
    <i class="fas fa-car-side bg-car-animation car-1"></i>
    <i class="fas fa-shuttle-van bg-car-animation car-2"></i>

    {{-- B. CARD REGISTER --}}
    <div class="login-card">
        
        {{-- LOGO --}}
        <div class="mb-4">
            <a href="{{ route('home') }}" style="text-decoration: none;">
                <h3 class="fw-bold" style="color: #0b2347;">
                    <i class="fas fa-car text-primary me-2"></i>carShare
                </h3>
            </a>
        </div>

        <h4 class="fw-bold mb-1">Buat Akun Baru</h4>
        <p class="text-muted mb-4 small">Lengkapi data diri Anda untuk mulai menyewa mobil.</p>

        {{-- ALERT ERROR --}}
        @if($errors->any())
            <div class="alert alert-danger py-2 small rounded-3 text-start">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORM REGISTER --}}
        <form action="{{ route('pelanggan.register') }}" method="POST">
            @csrf
            
            <div class="row g-3 text-start">
                {{-- NAMA --}}
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-secondary">NAMA LENGKAP *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" name="nama" class="form-control form-control-custom input-with-icon" placeholder="Sesuai KTP" value="{{ old('nama') }}" required>
                    </div>
                </div>
                {{-- EMAIL --}}
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-secondary">EMAIL *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control form-control-custom input-with-icon" placeholder="@gmail.com" value="{{ old('email') }}" required>
                    </div>
                </div>
                {{-- TELEPON --}}
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-secondary">NO. TELEPON / WA *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fab fa-whatsapp"></i></span>
                        <input type="text" name="no_telepon" class="form-control form-control-custom input-with-icon" placeholder="08..." value="{{ old('no_telepon') }}" required>
                    </div>
                </div>
                {{-- ALAMAT --}}
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-secondary">ALAMAT LENGKAP *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                        <input type="text" name="alamat" class="form-control form-control-custom input-with-icon" placeholder="Domisili" value="{{ old('alamat') }}" required>
                    </div>
                </div>
                {{-- SIM --}}
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-secondary">NO. SIM A *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                        <input type="text" name="no_sim" class="form-control form-control-custom input-with-icon" placeholder="Nomor SIM" value="{{ old('no_sim') }}" required>
                    </div>
                </div>
                {{-- KTP --}}
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-secondary">NO. KTP *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-fingerprint"></i></span>
                        <input type="text" name="no_ktp" class="form-control form-control-custom input-with-icon" placeholder="NIK KTP" value="{{ old('no_ktp') }}" required>
                    </div>
                </div>

                {{-- PASSWORD (DENGAN TOGGLE MATA) --}}
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-secondary">PASSWORD *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" id="regPassword" class="form-control form-control-custom input-with-icon" placeholder="Min 6 Karakter" required>
                        {{-- Tombol Mata --}}
                        <button type="button" class="btn btn-link text-decoration-none" 
                                style="position: absolute; right: 10px; z-index: 100; top: 5px; color: #aaa;" 
                                onclick="toggleRegPassword('regPassword', 'iconRegPass')">
                            <i class="fas fa-eye" id="iconRegPass"></i>
                        </button>
                    </div>
                </div>

                {{-- KONFIRMASI PASSWORD (DENGAN TOGGLE MATA) --}}
                <div class="col-md-6">
                    <label class="form-label small fw-bold text-secondary">KONFIRMASI *</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-check-double"></i></span>
                        <input type="password" name="password_confirmation" id="regConfirm" class="form-control form-control-custom input-with-icon" placeholder="Ulangi Password" required>
                        {{-- Tombol Mata --}}
                        <button type="button" class="btn btn-link text-decoration-none" 
                                style="position: absolute; right: 10px; z-index: 100; top: 5px; color: #aaa;" 
                                onclick="toggleRegPassword('regConfirm', 'iconRegConf')">
                            <i class="fas fa-eye" id="iconRegConf"></i>
                        </button>
                    </div>
                </div>
            </div>

            {{-- CHECKBOX --}}
            <div class="form-check mt-4 text-start">
                <input class="form-check-input" type="checkbox" id="terms" required>
                <label class="form-check-label small text-muted" for="terms">
                    Saya menyetujui 
                    <a href="#" class="text-primary fw-bold text-decoration-none" data-bs-toggle="modal" data-bs-target="#termsModal">
                        Syarat & Ketentuan
                    </a>
                </label>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-pill shadow-sm mt-4 mb-3">
                <i class="fas fa-user-plus me-2"></i> BUAT AKUN SEKARANG
            </button>

            <div class="text-center">
                <p class="small text-muted mb-0">Sudah punya akun member?</p>
                <a href="{{ route('pelanggan.login.form') }}" class="fw-bold text-primary text-decoration-none small">Login Disini</a>
                <span class="text-muted mx-1">|</span>
                <a href="{{ route('home') }}" class="small text-secondary text-decoration-none">Kembali</a>
            </div>
        </form>
    </div>
</div>

{{-- MODAL SYARAT & KETENTUAN --}}
<div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius: 15px; border: none;">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold" id="termsModalLabel">Syarat dan Ketentuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-start p-4">
                <h6 class="fw-bold text-primary">1. Persyaratan Umum</h6>
                <p class="text-muted small">Pelanggan wajib berusia minimal 21 tahun dan memiliki KTP serta SIM A yang masih berlaku.</p>
                
                <h6 class="fw-bold text-primary mt-3">2. Dokumen Jaminan</h6>
                <p class="text-muted small">Untuk sewa lepas kunci, pelanggan wajib menitipkan dokumen asli (KTP/NPWP/KK) atau motor beserta STNK sebagai jaminan selama masa sewa.</p>
                
                <h6 class="fw-bold text-primary mt-3">3. Pembayaran & Denda</h6>
                <p class="text-muted small">Pembayaran dilakukan lunas di muka. Keterlambatan pengembalian akan dikenakan denda sebesar 10% dari harga sewa per jam.</p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-dismiss="modal">Saya Mengerti</button>
            </div>
        </div>
    </div>
</div>

{{-- SCRIPT TOGGLE PASSWORD (DINAMIS) --}}
<script>
    function toggleRegPassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>

@endsection