@extends('layouts.pelanggan')

@section('title', 'Tentang Kami - CarShare')

@section('content')
{{-- Link Assets Swiper.js --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<style>
    /* =========================================
       1. GLOBAL BACKGROUND: THEMA JALAN RAYA
       ========================================= */
    .page-content-wrapper {
        position: relative;
        width: 100%;
        overflow: hidden;
        background-color: #ffffff;
        /* Garis vertikal tipis seperti marka jalan raya */
        background-image: repeating-linear-gradient(
            to right,
            transparent,
            transparent 199px,
            rgba(13, 110, 253, 0.03) 200px
        );
    }

    /* --- A. ANIMASI MOBIL BERJALAN (LINTAS) --- */
    .bg-car-animation {
        position: absolute;
        color: #0d6efd;
        opacity: 0.12; /* Pas, tidak terlalu ngejreng */
        z-index: 0;
        pointer-events: none;
        filter: blur(1px);
    }

    .car-1 { top: 15%; left: -250px; font-size: 160px; animation: drive-right 28s linear infinite; }
    .car-2 { top: 48%; right: -200px; font-size: 90px; animation: drive-left 18s linear infinite; opacity: 0.15; }
    .car-3 { bottom: 12%; left: -250px; font-size: 130px; animation: drive-right 35s linear infinite; animation-delay: 3s; }

    @keyframes drive-right { 0% { transform: translateX(-250px); } 100% { transform: translateX(110vw); } }
    @keyframes drive-left { 0% { transform: translateX(0) scaleX(-1); } 100% { transform: translateX(-110vw) scaleX(-1); } }

    /* --- B. ANIMASI DIAM DI TEMPAT (FLOATING DECORATION) --- */
    .bg-static-deco {
        position: absolute;
        color: #0d6efd;
        z-index: 0;
        pointer-events: none;
        opacity: 0.08; /* Lebih samar dari mobil agar jadi background manis */
    }

    /* 1. Map Marker (Melayang Naik Turun) */
    .deco-map {
        top: 10%;
        right: 10%;
        font-size: 180px;
        animation: floating-vertical 6s ease-in-out infinite;
    }

    /* 2. Gear/Roda (Berputar Pelan) */
    .deco-gear {
        top: 40%;
        left: 5%;
        font-size: 150px;
        animation: rotating-slow 20s linear infinite;
    }

    /* 3. Panah Navigasi (Melayang Miring) */
    .deco-nav {
        bottom: 15%;
        right: 15%;
        font-size: 140px;
        animation: floating-diagonal 8s ease-in-out infinite;
    }

    /* Keyframes Gerak Di Tempat */
    @keyframes floating-vertical {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-25px); } /* Naik 25px */
    }

    @keyframes rotating-slow {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    @keyframes floating-diagonal {
        0%, 100% { transform: translate(0, 0); }
        50% { transform: translate(-15px, -15px); }
    }


    /* =========================================
       2. HISTORY SECTION STYLE
       ========================================= */
    .history-section {
        position: relative;
        background: transparent; 
        padding: 80px 0 150px 0;
        z-index: 1;
    }

    .wave-bg {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        line-height: 0;
        z-index: 1;
    }
    .wave-bg svg {
        position: relative;
        display: block;
        width: calc(100% + 1.3px);
        height: 120px;
    }
    .wave-bg .shape-fill { fill: #ffffff; }

    .history-content { position: relative; z-index: 2; }
    .sejarahSwiper { padding: 60px 0; }
    
    .history-card {
        background: #fff;
        transition: all 0.5s ease;
        opacity: 0.6;
        transform: scale(0.9);
        border-top: 5px solid #0d6efd;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    .swiper-slide-active .history-card {
        opacity: 1;
        transform: scale(1.1);
        box-shadow: 0 20px 50px rgba(13, 110, 253, 0.15) !important;
        border-top-width: 8px;
        z-index: 2;
    }

    .year-badge {
        display: inline-block;
        padding: 5px 25px;
        background: #e7f1ff;
        color: #0d6efd;
        font-weight: 800;
        border-radius: 50px;
        font-size: 1.3rem;
    }

    .swiper-button-next, .swiper-button-prev {
        color: #0d6efd;
        background: #fff;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
</style>

{{-- WRAPPER UTAMA --}}
<div class="page-content-wrapper">

    {{-- A. 🚗 ANIMASI MOBIL (BERGERAK LINTAS) --}}
    <i class="fas fa-car-side bg-car-animation car-1"></i>
    <i class="fas fa-shuttle-van bg-car-animation car-2"></i> 
    <i class="fas fa-car bg-car-animation car-3"></i>

    {{-- B. 📍 ANIMASI DIAM DI TEMPAT (FLOATING DECO) --}}
    <i class="fas fa-map-marker-alt bg-static-deco deco-map"></i>
    
    <i class="fas fa-cog bg-static-deco deco-gear"></i>
    
    <i class="fas fa-location-arrow bg-static-deco deco-nav"></i>

    {{-- Spacer Navbar --}}
    <div style="height: 100px;"></div>

    {{-- Hero Section --}}
    <section class="py-5 mb-5" style="position: relative; z-index: 1;">
        <div class="container text-center">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="{{ route('pelanggan.dashboard') }}">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tentang Kami</li>
                </ol>
            </nav>
            <h1 class="fw-bold display-4">Tentang Kami</h1>
            <p class="lead text-muted mx-auto" style="max-width: 700px;">
                CarShare hadir untuk memberikan solusi transportasi terbaik di Yogyakarta dan sekitarnya dengan mengutamakan kenyamanan dan keamanan Anda.
            </p>
        </div>
    </section>

    <div class="container pb-5" style="position: relative; z-index: 1;">
        {{-- Visi, Misi & Keunggulan --}}
        <div class="row g-4 mb-5">
            <div class="col-lg-7">
                <div class="card border-0 rounded-4 p-4 h-100 bg-white" style="box-shadow: 0 20px 60px rgba(0,0,0,0.08);">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary text-white rounded-circle p-3 me-3">
                            <i class="fas fa-bullseye fa-lg"></i>
                        </div>
                        <h3 class="fw-bold m-0">Visi & Misi</h3>
                    </div>
                    <div class="mb-4">
                        <h6 class="text-primary fw-bold text-uppercase small">Visi Perusahaan</h6>
                        <p class="fs-5">"Menjadi penyedia layanan rental mobil terbaik dan terpercaya di Indonesia."</p>
                    </div>
                    <div>
                        <h6 class="text-primary fw-bold text-uppercase small mb-3">Misi Kami</h6>
                        <ul class="list-unstyled">
                            <li class="mb-3 d-flex align-items-start">
                                <i class="fas fa-check-circle text-success me-3 mt-1"></i>
                                <span>Menyediakan armada yang selalu dalam kondisi bersih, harum, dan terawat secara rutin.</span>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="fas fa-check-circle text-success me-3 mt-1"></i>
                                <span>Memberikan pelayanan yang ramah, responsif, dan profesional kepada setiap pelanggan.</span>
                            </li>
                            <li class="mb-0 d-flex align-items-start">
                                <i class="fas fa-check-circle text-success me-3 mt-1"></i>
                                <span>Menawarkan harga sewa yang kompetitif, jujur, dan transparan tanpa biaya tersembunyi.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 bg-primary text-white shadow-lg rounded-4 p-4 h-100">
                    <h3 class="fw-bold mb-4">Kenapa Memilih Kami?</h3>
                    <div class="row g-3">
                        <div class="col-12 d-flex align-items-center bg-white bg-opacity-10 p-3 rounded-3">
                            <i class="fas fa-user-tie fa-2x me-3"></i>
                            <div><h6 class="mb-0 fw-bold">Driver Berpengalaman</h6><small class="opacity-75">Sopir ramah & hafal rute jalan.</small></div>
                        </div>
                        <div class="col-12 d-flex align-items-center bg-white bg-opacity-10 p-3 rounded-3">
                            <i class="fas fa-laptop fa-2x me-3"></i>
                            <div><h6 class="mb-0 fw-bold">Booking Website Mudah</h6><small class="opacity-75">Pesan kapan saja dan di mana saja.</small></div>
                        </div>
                        <div class="col-12 d-flex align-items-center bg-white bg-opacity-10 p-3 rounded-3">
                            <i class="fas fa-headset fa-2x me-3"></i>
                            <div><h6 class="mb-0 fw-bold">Dukungan 24/7</h6><small class="opacity-75">Siap membantu kendala Anda setiap saat.</small></div>
                        </div>
                        <div class="col-12 d-flex align-items-center bg-white bg-opacity-10 p-3 rounded-3">
                            <i class="fas fa-car-side fa-2x me-3"></i>
                            <div><h6 class="mb-0 fw-bold">Armada Terlengkap</h6><small class="opacity-75">City car, MPV, SUV, hingga Minibus.</small></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- SEJARAH PERUSAHAAN --}}
        <section class="history-section">
            <div class="container history-content text-center">
                <div class="mb-5">
                    <h2 class="fw-bold">Sejarah Perusahaan</h2>
                    <p class="text-muted">Perjalanan kami dalam membangun kepercayaan pelanggan sejak awal berdiri.</p>
                </div>

                <div class="swiper sejarahSwiper pb-5">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="history-card shadow-sm border-0 rounded-4 p-5 text-center">
                                <div class="year-badge mb-3">2017</div>
                                <p class="text-muted">Mulai merintis layanan transportasi dengan fokus utama pada area Yogyakarta, mengelola 13.000 kendaraan.</p>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="history-card shadow-sm border-0 rounded-4 p-5 text-center">
                                <div class="year-badge mb-3">2020</div>
                                <p class="text-muted">Ekspansi besar-besaran dan meraih sertifikasi ISO 9001:2015 dengan total armada mencapai 19.000 unit.</p>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="history-card shadow-sm border-0 rounded-4 p-5 text-center">
                                <div class="year-badge mb-3">2023</div>
                                <p class="text-muted">Mendapatkan sertifikasi K3 (ISO 45001:2018) dan mengukuhkan posisi dengan 24.000 armada aktif.</p>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>

            {{-- Elemen Wave Putih di bawah --}}
            <div class="wave-bg">
                <svg viewBox="0 0 1200 120" preserveAspectRatio="none">
                    <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V95.8C58.47,85.36,117.89,75,178.61,74.34,234.35,73.74,285.58,68.22,321.39,56.44Z" class="shape-fill"></path>
                </svg>
            </div>
        </section>

        {{-- Lokasi Cabang & Peta --}}
        <div class="row mt-5 pt-4">
            <div class="col-lg-5">
                <h3 class="fw-bold mb-4">Lokasi Cabang Kami</h3>
                <div class="list-group list-group-flush border-top bg-white rounded-3 p-2 shadow-lg">
                    <div class="list-group-item bg-transparent border-0 px-2 py-3">
                        <div class="d-flex"><i class="fas fa-map-marker-alt text-danger fs-4 me-3 mt-1"></i>
                        <div><h6 class="mb-1 fw-bold">Yogyakarta (Cabang Utama)</h6><p class="text-muted small mb-0">Jl. Anggur No. 1, Yogyakarta</p></div></div>
                    </div>
                    <div class="list-group-item bg-transparent border-0 px-2 py-3">
                        <div class="d-flex"><i class="fas fa-map-marker-alt text-secondary fs-4 me-3 mt-1"></i>
                        <div><h6 class="mb-1 fw-bold">Solo</h6><p class="text-muted small mb-0">Jl. Sugeng Riyadi No. 45, Surakarta</p></div></div>
                    </div>
                    <div class="list-group-item bg-transparent border-0 px-2 py-3">
                        <div class="d-flex"><i class="fas fa-map-marker-alt text-secondary fs-4 me-3 mt-1"></i>
                        <div><h6 class="mb-1 fw-bold">Semarang</h6><p class="text-muted small mb-0">Jl. Sugeng Riyadi No. 45, Surakarta</p></div></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden mt-4 mt-lg-0">
                    <div class="card-header bg-white border-0 py-3 px-4"><h6 class="m-0 fw-bold"><i class="fas fa-map-marked-alt me-2 text-primary"></i>Peta Cabang Yogyakarta</h6></div>
                    <div class="ratio ratio-21x9">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d473.5543828572712!2d110.40526338336515!3d-7.775196740109832!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a596f05bab74d%3A0xd5d088e02d14137!2sKost%20Griya%20Adevita!5e0!3m2!1sen!2sid!4v1768214846818!5m2!1sen!2sid" 
                            width="100%" 
                            height="100%" 
                            style="border:0; min-height: 400px;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
    var swiper = new Swiper(".sejarahSwiper", {
        slidesPerView: 1,
        spaceBetween: 30,
        centeredSlides: true,
        loop: true,
        autoplay: {
            delay: 3000, 
            disableOnInteraction: false, 
        },
        navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
        pagination: { el: ".swiper-pagination", clickable: true },
        breakpoints: { 1024: { slidesPerView: 3 } }
    });
</script>
@endsection