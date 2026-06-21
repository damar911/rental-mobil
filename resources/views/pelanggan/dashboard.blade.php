@extends('layouts.pelanggan')
@section('title', 'Dashboard - CarShare')
@section('content')

{{-- =========================================================
     1. HERO HEADER (KODE LAMA TETAP ADA)
   ========================================================= --}}
<header class="hero-header" style="position: relative; margin-top: -6rem; padding-top: 15rem; padding-bottom: 6rem; overflow: hidden;">
    
    {{-- GAMBAR LANGSUNG DARI ROOT PUBLIC --}}
    <img src="/carrent.jpg" 
         alt="Background Mobil" 
         style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: -2;">

    {{-- Lapisan Hitam --}}
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: -1;"></div>

    {{-- Teks --}}
    <div class="container text-center" style="position: relative; z-index: 2;">
        <div style="max-width: 900px; margin: 0 auto;">
            <h1 class="display-3 mb-3 text-white hero-title">Sewa Mobil Kebutuhan Anda</h1>
        </div>
    </div>

    {{-- Gelembung --}}
    <div class="custom-shape-divider-bottom" style="position: absolute; bottom: 0; left: 0; width: 100%; overflow: hidden; line-height: 0; transform: rotate(180deg); z-index: 3;">
        <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none" style="display: block; width: calc(100% + 1.3px); height: 100px;">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" style="fill: #ffffff;"></path>
        </svg>
    </div>
</header>

{{-- =========================================================
     2. TENTANG PERUSAHAAN (KODE LAMA TETAP ADA)
   ========================================================= --}}
<section id="tentang-kami" class="container py-5">
    <div class="row align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0">
            <img src="{{ asset('img/office-meeting.jpg') }}" 
                 onerror="this.src='https://images.unsplash.com/photo-1556761175-5973dc0f32e7?q=80&w=1632&auto=format&fit=crop'"
                 alt="Tim CarShare" 
                 class="img-fluid shadow" 
                 style="border-radius: 20px; width: 100%; height: 350px; object-fit: cover;">
        </div>
        <div class="col-lg-6 ps-lg-5">
            <span class="text-primary fw-bold text-uppercase small ls-1">PROFIL PERUSAHAAN</span>
            <h2 class="fw-bold mb-3 display-6" style="color: #222;">Mitra Perjalanan Terpercaya Anda </h2>
            <p class="text-muted mb-4" style="line-height: 1.8;">
                carShare hadir untuk menjawab kebutuhan transportasi masyarakat modern. Kami berkomitmen menyediakan armada kendaraan yang bersih, terawat, dan siap pakai untuk segala kebutuhan Anda.
            </p>
            <ul class="list-unstyled row">
                <li class="col-md-6 mb-2 fw-semibold text-dark"><i class="fas fa-check-circle text-primary me-2"></i> Harga Transparan</li>
                <li class="col-md-6 mb-2 fw-semibold text-dark"><i class="fas fa-check-circle text-primary me-2"></i> Unit Terawat</li>
                <li class="col-md-6 mb-2 fw-semibold text-dark"><i class="fas fa-check-circle text-primary me-2"></i> Lepas Kunci</li>
                <li class="col-md-6 mb-2 fw-semibold text-dark"><i class="fas fa-check-circle text-primary me-2"></i> Layanan 24 jam</li>
            </ul>

            <div class="mt-4">
                <a href="{{ route('pelanggan.tentang') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm">
                    Selengkapnya <i class="fas fa-chevron-right ms-2"></i>
                </a>
            </div>
        </div>
        
    </div>
</section>

{{-- === PEMBATAS GELOMBANG 1 === --}}
<div class="dark-wave-divider" style="position: relative; background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1502877338535-766e1452684a?q=80&w=1472&auto=format&fit=crop'); background-size: cover; background-position: center; height: 180px; width: 100%; margin: 60px 0;">
    <div class="divider-wave-top" style="position: absolute; top: 0; left: 0; width: 100%; overflow: hidden; line-height: 0;">
        <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none" style="display: block; width: calc(100% + 1.3px); height: 70px;">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" style="fill: #ffffff;"></path>
        </svg>
    </div>
    <div class="divider-wave-bottom" style="position: absolute; bottom: 0; left: 0; width: 100%; overflow: hidden; line-height: 0; transform: rotate(180deg);">
        <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none" style="display: block; width: calc(100% + 1.3px); height: 70px;">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" style="fill: #ffffff;"></path>
        </svg>
    </div>
</div>

{{-- =========================================================
     3. DAFTAR MOBIL (KODE LAMA TETAP ADA)
   ========================================================= --}}
<section id="daftar-mobil" class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold" style="color: #222;">Mobil Tersedia Untuk Anda</h2>
        <div class="section-title-line"></div>
    </div>

    <div class="row g-4">
        @forelse($mobils as $mobil)
        <div class="col-md-4">
            <div class="card card-mobil h-100 border-0">
                <div class="card-img-wrapper">
                    <span class="badge-status {{ $mobil->status == 'Tersedia' ? 'bg-success' : 'bg-danger' }}">
                        {{ $mobil->status }}
                    </span>
                    <img src="{{ asset('uploads/mobil/' . $mobil->foto) }}" class="card-img-top" alt="{{ $mobil->merek }}" style="height: 200px; object-fit: cover;">
                </div>            
                <div class="card-body px-4 pb-4 pt-0 d-flex flex-column">
                    <h5 class="fw-bold mb-1">{{ $mobil->merek }} {{ $mobil->model }}</h5>                  
                    <div class="text-muted small mb-3">
                        <i class="fas fa-calendar-alt text-warning me-1"></i> {{ $mobil->tahun }}
                        <span class="mx-1">|</span>
                        <i class="fas fa-cog"></i> {{ $mobil->transmisi }} |
                        <i class="fas fa-palette text-warning me-1"></i> {{ $mobil->warna }}
                    </div>            
                    <p class="text-muted small mb-0 fw-semibold">Harga Sewa</p>
                    <div class="mb-4">
                        <span class="price-tag">Rp {{ number_format($mobil->harga_sewa_per_hari, 0, ',', '.') }}</span>
                        <span class="text-muted small">/hari</span>
                    </div>

                    <div class="mt-auto">
                        @auth('pelanggan')
                            @if($mobil->status == 'Tersedia')
                                <a href="{{ route('pelanggan.sewa.create', $mobil->id_mobil) }}" class="btn btn-primary w-100 rounded-pill py-2 fw-bold">
                                    Sewa Sekarang
                                </a>
                            @else
                                <button class="btn btn-secondary w-100 rounded-pill py-2 fw-bold" disabled>
                                    Sedang Disewa
                                </button>
                            @endif
                        @else
                            <a href="{{ route('pelanggan.login.form') }}" class="btn btn-sewa-custom">
                                Login untuk Sewa
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
        @empty
            <div class="col-12 text-center">
                <p class="text-muted">Belum ada mobil yang tersedia saat ini.</p>
            </div>
        @endforelse
    </div>

    <div class="text-center mt-5">
        <a href="{{ route('pelanggan.sewa.all') }}" class="btn btn-outline-primary rounded-pill px-5 py-3 fw-bold shadow-sm" style="border-width: 2px;">
            Lihat Selengkapnya <i class="fas fa-arrow-right ms-2"></i>
        </a>
    </div>

</section>

{{-- === PEMBATAS GELOMBANG 2 === --}}
<div class="dark-wave-divider" style="position: relative; background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1502877338535-766e1452684a?q=80&w=1472&auto=format&fit=crop'); background-size: cover; background-position: center; height: 180px; width: 100%; margin: 60px 0;">
    <div class="divider-wave-top" style="position: absolute; top: 0; left: 0; width: 100%; overflow: hidden; line-height: 0;">
        <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none" style="display: block; width: calc(100% + 1.3px); height: 70px;">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" style="fill: #ffffff;"></path>
        </svg>
    </div>
    <div class="divider-wave-bottom" style="position: absolute; bottom: 0; left: 0; width: 100%; overflow: hidden; line-height: 0; transform: rotate(180deg);">
        <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none" style="display: block; width: calc(100% + 1.3px); height: 70px;">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" style="fill: #ffffff;"></path>
        </svg>
    </div>
</div>

{{-- =========================================================
     4. LAYANAN KAMI (KODE LAMA TETAP ADA)
   ========================================================= --}}
<section id="layanan-kami"class="container py-5">
    <div class="text-center mb-5">
        <p class="text-primary fw-bold small text-uppercase mb-1">KENAPA MEMILIH KAMI?</p>
        <h2 class="fw-bold">Layanan Kami</h2>
        <div class="section-title-line"></div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="service-card p-4 h-100 shadow-sm border" style="border-radius: 16px;">
                <div class="service-icon-wrapper mb-3" style="width: 50px; height: 50px; background-color: #eef4ff; color: #0d6efd; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                    <i class="fas fa-home"></i>
                </div>
                <h5 class="fw-bold">Home Service</h5>
                <p class="text-muted small">Layanan antar jemput mobil langsung ke depan pintu rumah Anda tanpa biaya tambahan.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="service-card p-4 h-100 shadow-sm border" style="border-radius: 16px;">
                <div class="service-icon-wrapper mb-3" style="width: 50px; height: 50px; background-color: #eef4ff; color: #0d6efd; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                    <i class="fas fa-clock"></i>
                </div>
                <h5 class="fw-bold">Layanan 24 Jam</h5>
                <p class="text-muted small">Bantuan darurat di jalan siap sedia membantu Anda kapanpun dibutuhkan.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="service-card p-4 h-100 shadow-sm border" style="border-radius: 16px;">
                <div class="service-icon-wrapper mb-3" style="width: 50px; height: 50px; background-color: #eef4ff; color: #0d6efd; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h5 class="fw-bold">Asuransi All Risk</h5>
                <p class="text-muted small">Setiap kendaraan dilindungi asuransi komprehensif untuk perjalanan Anda.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="service-card p-4 h-100 shadow-sm border" style="border-radius: 16px;">
                <div class="service-icon-wrapper mb-3" style="width: 50px; height: 50px; background-color: #eef4ff; color: #0d6efd; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                    <i class="fas fa-cog"></i>
                </div>
                <h5 class="fw-bold">Bengkel Resmi</h5>
                <p class="text-muted small">Kendaraan selalu dalam kondisi prima berkat dukungan bengkel resmi.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="service-card p-4 h-100 shadow-sm border" style="border-radius: 16px;">
                <div class="service-icon-wrapper mb-3" style="width: 50px; height: 50px; background-color: #eef4ff; color: #0d6efd; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                    <i class="fas fa-car"></i>
                </div>
                <h5 class="fw-bold">Mobil Pengganti</h5>
                <p class="text-muted small">Kami sediakan mobil pengganti jika terjadi kerusakan mesin lebih dari 4 jam.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="service-card p-4 h-100 shadow-sm border" style="border-radius: 16px;">
                <div class="service-icon-wrapper mb-3" style="width: 50px; height: 50px; background-color: #eef4ff; color: #0d6efd; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                    <i class="fas fa-file-contract"></i>
                </div>
                <h5 class="fw-bold">Legalitas Terjamin</h5>
                <p class="text-muted small">STNK dan dokumen kendaraan selalu hidup sesuai regulasi hukum.</p>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================
     5. LOKASI KAMI (KODE LAMA TETAP ADA)
   ========================================================= --}}
<section class="location-section" style="padding: 80px 0; background-color: #f9f9f9; text-align: center;">
    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
        <h5 style="color: #007bff; font-weight: bold; text-transform: uppercase; margin-bottom: 10px;">Lokasi Kami</h5>
        <h2 style="font-weight: 800; margin-bottom: 40px; color: #333;">Kunjungi Kantor Kami</h2>
        <div class="location-card" style="display: flex; flex-wrap: wrap; background: white; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border-radius: 15px; overflow: hidden; text-align: left;">
            <div class="map-container" style="flex: 1; min-width: 300px;">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d473.5543828572712!2d110.40526338336515!3d-7.775196740109832!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a596f05bab74d%3A0xd5d088e02d14137!2sKost%20Griya%20Adevita!5e0!3m2!1sen!2sid!4v1768214604134!5m2!1sen!2sid" 
                    width="100%" 
                    height="100%" 
                    style="border:0; min-height: 400px;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>   
            </div>
            <div class="info-container" style="flex: 1; padding: 40px; min-width: 300px; display: flex; flex-direction: column; justify-content: center;">
                <h3 style="font-weight: bold; margin-bottom: 20px; color: #333;">Kantor Pusat carShare</h3>
                <p style="color: #666; line-height: 1.6; margin-bottom: 20px;">Kami melayani dengan sepenuh hati untuk kenyamanan perjalanan Anda.</p>
                <div class="contact-details" style="margin-top: auto;">
                    <div style="display: flex; align-items: center; margin-bottom: 15px;"><span style="color: #007bff; margin-right: 15px; font-size: 1.2rem;">📍</span><span style="color: #444;">Jl. Anggur No. 1, Yogyakarta</span></div>
                    <div style="display: flex; align-items: center; margin-bottom: 15px;"><span style="color: #007bff; margin-right: 15px; font-size: 1.2rem;">📞</span><span style="color: #444;">(021) 8067-5777</span></div>
                    <div style="display: flex; align-items: center;"><span style="color: #007bff; margin-right: 15px; font-size: 1.2rem;">✉️</span><span style="color: #444;">cs@carshare.com</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================
     6. FITUR POP-UP PROMO (BARU - DIPERBESAR & PROFESIONAL)
   ========================================================= --}}
@guest('pelanggan') 
<div id="promoPopup" class="promo-overlay">
    <div class="promo-box">
        {{-- Tombol Close (Silang) --}}
        <button onclick="closePromo()" class="promo-close-btn">&times;</button>
        
        {{-- Konten Pop-up --}}
        <div class="row g-0 align-items-stretch">
            {{-- Bagian Gambar (Kiri) --}}
            <div class="col-md-6 d-none d-md-block ps-0 ls-0">
                <img src="https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?q=80&w=800&auto=format&fit=crop" 
                     class="promo-img h-100 w-100" alt="Promo Spesial" style="object-fit: cover;">
            </div>
            
            {{-- Bagian Teks (Kanan) --}}
            <div class="col-md-6 text-center p-5 promo-content d-flex flex-column justify-content-center">
                <div class="mb-4">
                    <span class="badge bg-warning text-dark fw-extra-bold px-3 py-2 rounded-pill text-uppercase ls-1">
                       🔥 HOT offering
                    </span>
                </div>
                <h2 class="fw-bold mb-3 lh-sm">Mulai Perjalanan Pertama Anda dengan Istimewa.</h2>
                <p class="text-muted mb-4 lead">
                    Rasakan kenyamanan berkendara premium lebih hemat. Nikmati potongan harga <span class="promo-highlight-text">20%</span> khusus untuk pendaftaran hari ini.
                </p>
                
                <a href="{{ route('pelanggan.register.form') }}" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow ls-1 btn-lg">
                    KLAIM DISKON & DAFTAR SEKARANG
                </a>
                
                <button onclick="closePromo()" class="btn btn-link text-muted mt-3 text-decoration-none fw-semibold">
                    Nanti Saja, Saya Ingin Lihat-Lihat Dulu
                </button>
            </div>
        </div>
    </div>
</div>

<style>

    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap');

    /* Terapkan ke Judul Utama */
    .hero-title {
        font-family: 'Poppins', sans-serif !important;
        font-weight: 0; /* Sangat Tebal */
        letter-spacing: -1px; /* Huruf agak merapat biar keren */
        text-shadow: 0px 4px 15px rgba(0,0,0,0.5); /* Bayangan agar teks 'nimbul' dari gambar */
    }
    /* 1. Overlay Hitam Transparan */
    .promo-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.75); /* Lebih gelap agar fokus */
        z-index: 9999;
        display: none;
        justify-content: center;
        align-items: center;
        backdrop-filter: blur(8px); /* Blur lebih kuat */
        animation: fadeIn 0.6s ease;
    }

    /* 2. Kotak Pop-up (DIPERBESAR & DIPERCANTIK) */
    .promo-box {
        background: white;
        width: 95%;
        max-width: 950px; /* LEBIH LEBAR */
        border-radius: 24px; /* Sudut lebih bulat */
        overflow: hidden;
        position: relative;
        box-shadow: 0 30px 60px rgba(0,0,0,0.4);
        transform: scale(0.9);
        animation: popUpAnim 0.6s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    /* Area Teks */
    .promo-content {
        background: linear-gradient(to bottom right, #ffffff, #f8f9fa);
    }

    /* Highlight Teks Diskon */
    .promo-highlight-text {
        color: #0d6efd;
        font-weight: 800;
        font-size: 1.2em;
    }

    /* 3. Tombol Silang (X) */
    .promo-close-btn {
        position: absolute;
        top: 20px;
        right: 25px;
        background: rgba(255, 255, 255, 0.8);
        border: none;
        font-size: 28px;
        color: #555;
        cursor: pointer;
        z-index: 10;
        line-height: 1;
        transition: 0.3s;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .promo-close-btn:hover { background: #fff; color: #000; transform: rotate(90deg); }

    /* Animasi */
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes popUpAnim { to { transform: scale(1); } }

    /* Helper Typography */
    .fw-extra-bold { font-weight: 800; }
    .ls-1 { letter-spacing: 1px; }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Cek sessionStorage agar tidak muncul terus-menerus
        if (!sessionStorage.getItem('promoDitutup')) {
            setTimeout(function() {
                document.getElementById('promoPopup').style.display = 'flex';
            }, 1500); // Delay sedikit lebih lama (1.5d) agar user sempat lihat halaman dulu
        }
    });

    function closePromo() {
        document.getElementById('promoPopup').style.display = 'none';
        sessionStorage.setItem('promoDitutup', 'true');
    }
</script>
@endguest

@endsection