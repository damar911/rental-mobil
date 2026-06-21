@extends('layouts.pelanggan')
@section('title', 'Semua Armada - CarShare')
{{-- Bagian Styles animasi dihapus karena sudah ada di layout utama --}}

@section('content')
{{-- Spacer agar konten tidak tertutup navbar fixed --}}
<div style="height: 100px;"></div>

{{-- 
    UPDATE: Menambahkan class 'position-relative' dan 'overflow-hidden' 
    serta style background gradient halus agar tidak polos putih.
--}}
<section id="daftar-mobil-lengkap" class="container-fluid py-5 position-relative overflow-hidden" style="margin-bottom: 0; background: linear-gradient(to bottom, #ffffff, #f4f7ff);">
    
    {{-- === 1. ELEMENT ANIMASI BACKGROUND (BARU) === --}}
    {{-- Gelembung Biru Kiri Atas --}}
    <div class="animasi-blob blob-1"></div>
    {{-- Gelembung Biru Kanan Bawah --}}
    <div class="animasi-blob blob-2"></div>
    {{-- Gelembung Kecil Tengah --}}
    <div class="animasi-blob blob-3"></div>

    {{-- Container konten utama (Diberi z-index agar di atas background) --}}
    <div class="container position-relative" style="z-index: 2;">
        
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color: #222;">Semua Armada Tersedia</h2>
            <p class="text-muted">Pilih kendaraan terbaik untuk perjalanan Anda tanpa batas pilihan.</p>
            <div class="section-title-line"></div>
        </div>

        <style>
            /* === TAMBAHAN CSS UNTUK ANIMASI BACKGROUND === */
            .animasi-blob {
                position: absolute;
                border-radius: 50%;
                filter: blur(50px); /* Efek blur agar halus */
                opacity: 0.6;
                z-index: 0;
                animation: float-inplace 6s ease-in-out infinite; /* Animasi gerak */
            }

            /* Posisi & Warna Blob 1 */
            .blob-1 {
                top: -50px;
                left: -50px;
                width: 400px;
                height: 400px;
                background: rgba(13, 110, 253, 0.08); /* Biru transparan */
            }

            /* Posisi & Warna Blob 2 */
            .blob-2 {
                bottom: -50px;
                right: -50px;
                width: 350px;
                height: 350px;
                background: rgba(13, 110, 253, 0.1); /* Biru agak tebal dikit */
                animation-delay: 2s; /* Biar geraknya tidak barengan */
            }

             /* Posisi & Warna Blob 3 */
             .blob-3 {
                top: 40%;
                left: 20%;
                width: 200px;
                height: 200px;
                background: rgba(13, 200, 253, 0.05); /* Biru muda */
                animation-delay: 4s;
            }

            /* Keyframes: Gerak ditempat (Naik Turun Sedikit) */
            @keyframes float-inplace {
                0% { transform: translateY(0px) scale(1); }
                50% { transform: translateY(-20px) scale(1.05); } /* Gerak 20px saja */
                100% { transform: translateY(0px) scale(1); }
            }

            /* === CSS ASLI ANDA (TIDAK DIKURANGI) === */
            /* 1. CONTAINER UTAMA SEARCH & FILTER */
            .search-container-modern {
                display: flex;
                align-items: center;
                background: #fff;
                padding: 8px 12px;
                border-radius: 50px;
                box-shadow: 0 4px 20px rgba(0,0,0,0.08);
                max-width: 1000px;
                margin: 0 auto;
                gap: 15px;
                border: 1px solid #eaeaea;
            }

            /* 2. GROUP INPUT SEARCH (MEMANJANG) */
            .search-input-group {
                display: flex;
                align-items: center;
                flex-grow: 1;
                padding-left: 15px;
            }

            .search-input-group i {
                color: #0d6efd;
                margin-right: 12px;
                font-size: 18px;
            }

            .search-input {
                border: none;
                outline: none;
                width: 100%;
                font-size: 16px;
                color: #444;
                background: transparent;
            }

            /* 3. TOMBOL CARI BIRU */
            .btn-cari-modern {
                background-color: #0d6efd;
                color: #fff;
                border: none;
                padding: 12px 30px;
                border-radius: 50px;
                font-weight: 700;
                transition: all 0.3s ease;
                white-space: nowrap;
            }

            .btn-cari-modern:hover {
                background-color: #0b5ed7;
                transform: scale(1.03);
            }

            /* 4. IKON FILTER GABUNGAN (BULAT) */
            .filter-dropdown-combined {
                position: relative;
            }

            .btn-filter-icon {
                background: #ffffff;
                border: 1.5px solid #0d6efd;
                width: 50px;
                height: 50px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                transition: all 0.3s ease;
                color: #0d6efd;
                padding: 0;
            }

            .btn-filter-icon:hover {
                background: #0d6efd;
                color: #ffffff;
                transform: rotate(90deg);
            }

            /* 5. MENU POPUP UTAMA (FIX: PENGHILANG CELAH) */
            .filter-menu-popup {
                display: none;
                position: absolute;
                top: 55px; /* Jarak agar menempel dengan area transparan */
                right: 0;
                background: #fff;
                min-width: 220px;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.15);
                z-index: 1050;
                padding: 10px 0;
                border: 1px solid #eee;
            }

            /* Jembatan transparan agar menu tidak hilang saat kursor bergerak dari tombol ke popup */
            .filter-menu-popup::before {
                content: "";
                position: absolute;
                top: -15px;
                right: 0;
                width: 100%;
                height: 15px;
                background: transparent;
            }

            .filter-dropdown-combined:hover .filter-menu-popup {
                display: block;
            }

            /* 6. GRUP ITEM KATEGORI */
            .filter-item-group {
                position: relative;
            }

            .filter-label {
                padding: 12px 20px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                cursor: pointer;
                font-weight: 600;
                color: #444;
                transition: 0.3s;
            }

            .filter-label:hover {
                background-color: #f8f9fa;
                color: #0d6efd;
            }

            /* 7. SUB-MENU (PINDAH KE KANAN & FIX UX) */
            .filter-sub-menu {
                display: none;
                position: absolute;
                top: -10px;
                left: 100%; /* PINDAH KE KANAN */
                background: #fff;
                min-width: 180px;
                border-radius: 12px;
                box-shadow: 10px 10px 30px rgba(0,0,0,0.15);
                border: 1px solid #eee;
                margin-left: 0; /* Menempel rapat */
                max-height: 350px;
                overflow-y: auto;
                z-index: 1100;
            }

            /* Jembatan transparan samping agar menu tidak hilang saat kursor pindah ke sub-menu */
            .filter-sub-menu::before {
                content: "";
                position: absolute;
                top: 0;
                left: -15px;
                width: 15px;
                height: 100%;
                background: transparent;
            }

            .filter-item-group:hover .filter-sub-menu {
                display: block;
            }

            .filter-sub-menu a {
                display: block;
                padding: 10px 15px;
                color: #555;
                text-decoration: none;
                font-size: 14px;
                transition: 0.2s;
            }

            .filter-sub-menu a:hover {
                background-color: #f8f9fa;
                color: #0d6efd;
                padding-left: 20px;
            }

            /* Scrollbar Styling */
            .filter-sub-menu::-webkit-scrollbar {
                width: 6px;
            }
            .filter-sub-menu::-webkit-scrollbar-thumb {
                background: #ccc;
                border-radius: 10px;
            }
        </style>

        <div class="mb-5">
            <form action="{{ route('pelanggan.sewa.all') }}" method="GET" id="filterForm">
                <div class="search-container-modern">
                    <div class="search-input-group">
                        <i class="fas fa-search"></i>
                        <input type="text" name="search" class="search-input" placeholder="Cari mobil kebutuhan Anda..." value="{{ request('search') }}">
                    </div>

                    <button type="submit" class="btn-cari-modern">Cari Mobil</button>

                    <div class="filter-dropdown-combined">
                        <button type="button" class="btn-filter-icon">
                            <i class="fas fa-layer-group"></i> 
                        </button>
                            {{-- Atau gunakan ikon SVG/FontAwesome sesuai gambar Anda --}}                   
                        <div class="filter-menu-popup">
                            
                            {{-- [BARU] FILTER CABANG --}}
                            {{-- Logika: Jika $daftarCabang ada, loop datanya dan tampilkan nama_cabang --}}
                            <div class="filter-item-group">
                                <div class="filter-label">
                                    <span>Cabang</span>
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                                <div class="filter-sub-menu">
                                    <a href="#" onclick="applyFilter('cabang', '')">Semua Cabang</a>    
                                    @if(isset($daftarCabang))
                                        @foreach($daftarCabang as $cab)
                                            {{-- value=id_cabang (untuk filter), text=nama_cabang (untuk tampilan) --}}
                                            <a href="#" onclick="applyFilter('cabang', '{{ $cab->id_cabang }}')">
                                                {{ $cab->nama_cabang }}
                                            </a>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                            {{-- [AKHIR BARU] --}}

                            <div class="filter-item-group">
                                <div class="filter-label">
                                    <span>Transmisi</span>
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                                <div class="filter-sub-menu">
                                    <a href="#" onclick="applyFilter('transmisi', '')">Semua</a>
                                    @foreach($daftarTransmisi as $tr)
                                        <a href="#" onclick="applyFilter('transmisi', '{{ $tr->transmisi }}')">{{ $tr->transmisi }}</a>
                                    @endforeach
                                </div>
                            </div>

                            <div class="filter-item-group">
                                <div class="filter-label">
                                    <span>Tahun</span>
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                                <div class="filter-sub-menu">
                                    <a href="#" onclick="applyFilter('tahun', '')">Semua</a>
                                    @foreach($daftarTahun as $t)
                                        <a href="#" onclick="applyFilter('tahun', '{{ $t->tahun }}')">{{ $t->tahun }}</a>
                                    @endforeach
                                </div>
                            </div>

                            <div class="filter-item-group">
                                <div class="filter-label">
                                    <span>Merek</span>
                                    <i class="fas fa-chevron-right"></i>
                                </div>
                                <div class="filter-sub-menu">
                                    <a href="#" onclick="applyFilter('merek', '')">Semua</a>
                                    @foreach($daftarMerek as $m)
                                        <a href="#" onclick="applyFilter('merek', '{{ $m->merek }}')">{{ $m->merek }}</a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="transmisi" id="input_transmisi" value="{{ request('transmisi') }}">
                <input type="hidden" name="tahun" id="input_tahun" value="{{ request('tahun') }}">
                <input type="hidden" name="merek" id="input_merek" value="{{ request('merek') }}">
                {{-- [BARU] Input Hidden untuk Cabang --}}
                <input type="hidden" name="cabang" id="input_cabang" value="{{ request('cabang') }}">
            </form>
        </div>


        <div class="row g-4">
            {{-- LOOPING SEMUA MOBIL --}}
            @forelse($mobils as $mobil)
            <div class="col-md-4">
                {{-- Tambah style background putih agar tidak transparan kena background animasi --}}
                <div class="card card-mobil h-100 border-0 shadow-sm" style="background: #fff;">
                    <div class="card-img-wrapper">
                        <span class="badge-status {{ $mobil->status == 'Tersedia' ? 'bg-success' : 'bg-danger' }}">
                            {{ $mobil->status }}
                        </span>
                        <img src="{{ asset('uploads/mobil/' . $mobil->foto) }}" class="card-img-top" alt="{{ $mobil->merek }}" style="height: 200px; object-fit: cover;">
                    </div>            
                    <div class="card-body px-4 pb-4 pt-0 d-flex flex-column">
                        <h5 class="fw-bold mb-1">{{ $mobil->merek }} {{ $mobil->model }}</h5>   
                        
                        {{-- [BARU] Menampilkan Nama Cabang di Card --}}
                        <p class="text-muted small mb-2">
                            @if(isset($mobil->cabang))
                                <i class="fas fa-map-marker-alt text-danger me-1"></i> {{ $mobil->cabang->nama_cabang }}
                            @endif
                        </p>

                        <div class="text-muted small mb-3">
                            <i class="fas fa-calendar-alt"></i> {{ $mobil->tahun }} | 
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
                                <a href="{{ route('pelanggan.login.form') }}" class="btn btn-primary w-100 rounded-pill py-2 fw-bold">
                                    Login untuk Sewa
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">Belum ada armada mobil yang dapat ditampilkan.</p>
                </div>
            @endforelse
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-bold">
                <i class="fas fa-arrow-left me-2"></i> Kembali ke Beranda
            </a>
        </div>
    
    </div> {{-- Penutup Container Utama --}}

</section>

{{-- Script tetap ada untuk mengatur menu navigasi di halaman ini --}}
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
        navLinks.forEach(link => {
            const text = link.textContent.trim().toLowerCase();
            if (text === 'tentang' || text === 'sewa' || text === 'kontak') {
                link.parentElement.style.display = 'none';
            }
        });
    });
</script>

{{-- Letakkan tepat di bawah script navigasi yang sudah ada --}}
<script>
    // Fungsi untuk menjalankan filter otomatis saat opsi dropdown diklik
    function applyFilter(category, value) {
        // 1. Masukkan nilai ke input hidden (input_transmisi, input_tahun, input_merek, atau input_cabang)
        const inputElement = document.getElementById('input_' + category);
        if (inputElement) {
            inputElement.value = value;
            
            // 2. Kirim form (filterForm) secara otomatis ke controller
            document.getElementById('filterForm').submit();
        }
    }

    // Script navigasi Anda yang sudah ada tetap biarkan di sini
    document.addEventListener("DOMContentLoaded", function() {
        const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
        navLinks.forEach(link => {
            const text = link.textContent.trim().toLowerCase();
            if (text === 'tentang' || text === 'sewa' || text === 'kontak') {
                link.parentElement.style.display = 'none';
            }
        });
    });
</script>
@endsection