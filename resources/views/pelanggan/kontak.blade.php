@extends('layouts.pelanggan')

@section('title', 'Hubungi Kami - CarShare')

@push('styles')
<style>
    /* 1. RESET BACKGROUND BODY (Mencegah Double Background) */
    html, body {
        background-image: none !important;
        background-color: #f8f9fa !important;
    }

    /* 2. HEADER GAMBAR (Satu-satunya background gambar) */
    .hero-header {
        position: relative;
        background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.8)), url('https://images.unsplash.com/photo-1502877338535-766e1452684a?q=80&w=1472&auto=format&fit=crop');
        background-repeat: no-repeat !important;
        background-size: cover !important;
        background-position: center center !important;
        min-height: 55vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding-bottom: 6rem;
        margin-top: -6rem; 
        padding-top: 8rem;
    }
    /* 3. MOTIF DEKORATIF KARTU DENGAN HEADSET */
    .info-kontak-wrapper {
        position: relative;
        overflow: hidden; 
    }

    /* Penambahan Ikon Headset Dekoratif */
    .info-kontak-wrapper::before {
        content: "\f58d"; /* Kode FontAwesome untuk headset */
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        position: absolute;
        top: 20px;
        right: -20px;
        font-size: 10rem; /* Ukuran besar sesuai contoh */
        color: rgba(255, 255, 255, 0.1); /* Putih sangat transparan */
        transform: rotate(-15deg);
        z-index: 1;
    }

    /* Motif Gelombang Halus (Tetap dipertahankan) */
    .info-kontak-wrapper::after {
        content: ""; position: absolute; bottom: -20px; left: -20px;
        width: 150px; height: 150px; background: rgba(255, 255, 255, 0.05);
        border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%; z-index: 1;
    }

    /* Pastikan konten utama berada di depan headset */
    .konten-kontak { position: relative; z-index: 2; }

    /* Gelombang Putih */
    .custom-shape-divider-bottom {
        position: absolute; bottom: 0; left: 0; width: 100%; overflow: hidden; line-height: 0; transform: rotate(180deg);
    }
    .custom-shape-divider-bottom svg {
        position: relative; display: block; width: calc(100% + 1.3px); height: 80px;
    }
    .shape-fill { fill: #f8f9fa; }

    /* Style Icon & Form */
    .icon-box {
        width: 45px; height: 45px; background: rgba(255, 255, 255, 0.2);
        border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.3rem;
    }
    .form-control:focus, .form-select:focus {
        background-color: #fff !important; border: 1px solid #0d6efd !important; box-shadow: none;
    }
    .accordion-button:not(.collapsed) {
        color: #0d6efd; background-color: #e7f1ff; box-shadow: none;
    }
    .accordion-button:focus { box-shadow: none; }
</style>
@endpush

@section('content')

{{-- BAGIAN 1: HEADER --}}
<header class="hero-header">
    <div class="container text-center" style="position: relative; z-index: 2;">
        <div style="max-width: 900px; margin: 0 auto;">
            <h1 class="display-4 fw-bold mb-3 text-white" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">Hubungi Kami</h1>
            <p class="lead text-white-50">
                Kami siap membantu Anda menemukan mobil terbaik untuk kebutuhan Anda.
            </p>
        </div>
    </div>
    <div class="custom-shape-divider-bottom">
        <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
        </svg>
    </div>
</header>

{{-- BAGIAN 2: KONTEN UTAMA --}}
<div class="container pb-5" style="margin-top: -100px; position: relative; z-index: 10;">

    {{-- KARTU KONTAK (INFO + FORM) --}}
    <div class="card border-0 shadow-lg overflow-hidden mb-5" style="border-radius: 20px; min-height: 550px;">
        <div class="row g-0 h-100">
            
            {{-- Kiri: Info Kontak (Biru) --}}
            <div class="col-lg-5 p-5 text-white d-flex flex-column justify-content-between info-kontak-wrapper" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
                <div class="konten-kontak">
                    <h3 class="fw-bold mb-4">Info Kontak</h3>
                    <p class="mb-5 text-white-50">Hubungi tim support kami melalui saluran berikut:</p>
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="icon-box me-3"><i class="fas fa-map-marker-alt"></i></div>
                        <div><h6 class="fw-bold mb-1">ALAMAT KANTOR</h6><p class="mb-0 text-white-50 small">Jl. Anggur No. 1, Yogyakarta</p></div>
                    </div>

                    <div class="d-flex align-items-center mb-4">
                        <div class="icon-box me-3"><i class="fas fa-envelope"></i></div>
                        <div><h6 class="fw-bold mb-1">EMAIL SUPPORT</h6><p class="mb-0 text-white-50 small">suport@carshare.com</p></div>
                    </div>

                    <div class="d-flex align-items-center mb-4">
                        <div class="icon-box me-3"><i class="fas fa-phone-alt"></i></div>
                        <div><h6 class="fw-bold mb-1">CALL CENTER</h6><p class="mb-0 text-white-50 small">0812-6060-9090</p></div>
                    </div>
                </div>

                <div class="mt-4 konten-kontak">
                    <p class="small mb-2 text-white-50">Butuh respon cepat?</p>
                    <a href="https://wa.me/62882005181671?text=Halo%20Min%20Car%2C%20saya%20ingin%20bertanya%20mengenai%20ketersediaan%20mobil!" 
                    target="_blank" 
                    class="btn btn-success w-100 rounded-pill fw-bold py-3 shadow-sm border-0">
                        <i class="fab fa-whatsapp me-2 fs-5"></i> Chat WhatsApp
                    </a>
                </div>
            </div>

            {{-- Kanan: Form Pesan (Putih) --}}
            <div class="col-lg-7 p-5 form-pesan-wrapper">
                <div class="konten-kontak">
                    <h3 class="fw-bold mb-4 text-dark">Kirim Pesan</h3>
                    
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('pelanggan.kontak.kirim') }}">
                        @csrf
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-secondary">NAMA LENGKAP</label>
                                <input type="text" class="form-control bg-light border-0 p-3" name="nama" placeholder=" " required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-secondary">EMAIL</label>
                                <input type="email" class="form-control bg-light border-0 p-3" name="email" placeholder=" " required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold small text-secondary">PESAN ANDA</label>
                                <textarea class="form-control bg-light border-0 p-3" name="pesan" rows="5" placeholder="Tuliskan pesan Anda di sini..." required></textarea>
                            </div>
                            <div class="col-12 mt-2">
                                <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm">
                                    <i class="fas fa-paper-plane me-2"></i> Kirim Pesan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    

    {{-- FAQ SECTION --}}
    <div class="row justify-content-center mt-5 pt-3">
        <div class="col-lg-8">
            <div class="text-center mb-5">
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fw-bold mb-2">FAQ</span>
                <h2 class="fw-bold" style="color: #222;">Pertanyaan Umum</h2>
            </div>

            <div class="accordion accordion-flush shadow-sm rounded-4 overflow-hidden bg-white" id="faqAccordion">
                {{-- FAQ 1 --}}
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold py-4 px-4" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                            <i class="bi bi-question-circle-fill text-primary me-3 fs-5"></i> Apakah sewa mobil bisa lepas kunci?
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body px-4 pb-4 text-muted border-top">Ya, carShare menyediakan layanan lepas kunci dengan syarat menyerahkan dokumen jaminan (KTP, SIM A, NPWP/KK).</div>
                    </div>
                </div>
                {{-- FAQ 2 --}}
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold py-4 px-4" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                            <i class="bi bi-tools text-primary me-3 fs-5"></i> Bagaimana jika mobil bermasalah di jalan?
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body px-4 pb-4 text-muted border-top">Kami memiliki layanan Roadside Assistance 24 Jam. Hubungi Call Center kami, tim teknisi akan datang atau kami siapkan mobil pengganti.</div>
                    </div>
                </div>
                {{-- FAQ 3 --}}
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-bold py-4 px-4" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                            <i class="bi bi-wallet-fill text-primary me-3 fs-5"></i> Metode pembayaran apa yang tersedia?
                        </button>
                    </h2>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body px-4 pb-4 text-muted border-top">Kami menerima pembayaran via Transfer Bank (BCA, Mandiri, BRI), E-Wallet (GoPay, OVO, Dana), dan Kartu Kredit.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
{{-- BATAS AKHIR KONTEN - TIDAK ADA MAP DI BAWAH SINI --}}
@endsection