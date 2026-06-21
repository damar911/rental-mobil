@extends('layouts.pelanggan')

@section('title', 'Sewa Mobil - CarShare')

@push('styles')
<style>
    /* =========================================
       STYLE UTAMA (TIDAK DIKURANGI)
       ========================================= */
    .sewa-wrapper {
        position: relative; min-height: 100vh; width: 100%; background-color: #f8f9fa;
        background-image: repeating-linear-gradient(to right, transparent, transparent 199px, rgba(13, 110, 253, 0.05) 200px);
        display: flex; align-items: center; justify-content: center;
        padding-top: 100px; padding-bottom: 50px; overflow: hidden;
    }
    .bg-car-animation { position: absolute; color: #0d6efd; opacity: 0.08; z-index: 0; pointer-events: none; filter: blur(2px); }
    .car-1 { top: 20%; left: -200px; font-size: 150px; animation: drive-right 25s linear infinite; }
    .car-2 { bottom: 10%; right: -200px; font-size: 100px; animation: drive-left 20s linear infinite; }
    @keyframes drive-right { 0% { transform: translateX(-250px); } 100% { transform: translateX(100vw); } }
    @keyframes drive-left { 0% { transform: translateX(0) scaleX(-1); } 100% { transform: translateX(-100vw) scaleX(-1); } }

    .sewa-card {
        background: white; border-radius: 25px; box-shadow: 0 25px 50px rgba(0,0,0,0.15);
        overflow: hidden; display: flex; flex-wrap: wrap; position: relative; z-index: 10; width: 100%;
        animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .left-info-panel {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        width: 40%; padding: 40px; color: white; position: relative; overflow: hidden;
        display: flex; flex-direction: column; justify-content: center;
    }
    .right-form-panel { width: 60%; padding: 50px; background: #fff; }
    .floating-icon { position: absolute; color: rgba(255, 255, 255, 0.1); pointer-events: none; }
    .icon-wheel { top: -20px; right: -20px; font-size: 150px; animation: rotate-slow 20s linear infinite; }
    .icon-map { bottom: 20px; left: 20px; font-size: 80px; animation: float 6s ease-in-out infinite; }
    
    @keyframes rotate-slow { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
    @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }
    @keyframes slideUp { from { transform: translateY(50px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

    @media (max-width: 991px) {
        .left-info-panel, .right-form-panel { width: 100%; }
        .sewa-wrapper { align-items: flex-start; padding-top: 120px; }
    }

    .form-control-custom { background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 12px; padding: 15px; }
    .form-control-custom:focus { background-color: #fff; border-color: #0d6efd; box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1); }
    .info-list-item { background: rgba(255,255,255,0.1); padding: 10px 15px; border-radius: 10px; margin-bottom: 10px; font-size: 0.9rem; display: flex; align-items: center; }
    .info-list-item i { width: 25px; }

    /* =========================================
       STYLE MODAL KONFIRMASI
       ========================================= */
    .modal-confirm-content { border-radius: 20px; border: none; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
    .modal-header-custom { background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); color: white; padding: 20px 30px; border-bottom: none; }
    .detail-row { display: flex; justify-content: space-between; margin-bottom: 10px; border-bottom: 1px dashed #eee; padding-bottom: 10px; }
    .detail-row:last-child { border-bottom: none; }
    .detail-label { color: #6c757d; font-size: 0.9rem; }
    .detail-value { font-weight: bold; color: #333; }
    .total-price-box { background-color: #e7f1ff; color: #0d6efd; padding: 20px; border-radius: 12px; text-align: center; margin-top: 20px; }
    .modal {z-index: 100000 !important; /* Lebih tinggi dari Navbar (99999) */}
    .modal-backdrop { z-index: 99999 !important; /* Agar layar gelap menutupi Navbar juga */}
</style>
@endpush

@section('content')

<div class="sewa-wrapper">

    <i class="fas fa-car-side bg-car-animation car-1"></i>
    <i class="fas fa-shuttle-van bg-car-animation car-2"></i>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                {{-- MAIN CARD --}}
                <div class="sewa-card">
                    
                    {{-- PANEL KIRI (BIRU - INFO MOBIL) --}}
                    <div class="left-info-panel">
                        <i class="fas fa-steering-wheel floating-icon icon-wheel"></i> 
                        <i class="fas fa-map-marked-alt floating-icon icon-map"></i>

                        <div style="position: relative; z-index: 2;">
                            <h5 class="text-white-50 text-uppercase ls-1 mb-2 small fw-bold">Detail Kendaraan</h5>
                            <h2 class="fw-bold mb-4">{{ $mobil->merek }} {{ $mobil->model }}</h2>
                            
                            <div class="bg-white p-2 rounded-3 shadow-sm mb-4">
                                <img src="{{ asset('uploads/mobil/' . $mobil->foto) }}" class="img-fluid rounded-2 w-100" style="height: 180px; object-fit: cover;">
                            </div>

                            <div class="info-list">
                                <div class="info-list-item"><i class="fas fa-palette"></i> Warna: <strong>{{ $mobil->warna }}</strong></div>
                                <div class="info-list-item"><i class="fas fa-cogs"></i> Transmisi: <strong>{{ $mobil->transmisi }}</strong></div>
                                <div class="info-list-item"><i class="fas fa-calendar"></i> Tahun: <strong>{{ $mobil->tahun }}</strong></div>
                                <div class="info-list-item"><i class="fas fa-tag"></i> Harga: <strong>Rp {{ number_format($mobil->harga_sewa_per_hari, 0, ',', '.') }}/hari</strong></div>
                            </div>
                        </div>
                    </div>

                    {{-- PANEL KANAN (PUTIH - FORM SEWA) --}}
                    <div class="right-form-panel">
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-primary text-white rounded-circle p-3 me-3">
                                <i class="fas fa-calendar-alt fa-lg"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-0" style="color: #0b2347;">Formulir Sewa</h4>
                                <small class="text-muted">Lengkapi jadwal perjalanan Anda</small>
                            </div>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger rounded-3 mb-4 small">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                                </ul>
                            </div>
                        @endif

                        <form id="formSewa" action="{{ route('pelanggan.sewa.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="id_mobil" value="{{ $mobil->id_mobil }}">
                            {{-- Simpan harga per hari untuk JS --}}
                            <input type="hidden" id="hargaPerHari" value="{{ $mobil->harga_sewa_per_hari }}">

                            <div class="mb-4">
                                <label class="form-label fw-bold text-secondary small">TANGGAL MULAI SEWA</label>
                                <input type="date" name="tgl_sewa" id="tgl_sewa" class="form-control form-control-custom" required>
                            </div>

                            <div class="mb-5">
                                <label class="form-label fw-bold text-secondary small">TANGGAL PENGEMBALIAN</label>
                                <input type="date" name="tgl_kembali" id="tgl_kembali" class="form-control form-control-custom" required>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="button" onclick="showConfirmation()" class="btn btn-primary rounded-pill py-3 fw-bold shadow-sm">
                                    <i class="fas fa-paper-plane me-2"></i> AJUKAN SEWA SEKARANG
                                </button>
                                <a href="{{ route('pelanggan.sewa.all') }}" class="btn btn-light rounded-pill py-3 fw-bold text-muted">
                                    Batal / Kembali
                                </a>
                            </div>
                        </form>
                    </div>

                </div> 
            </div>
        </div>
    </div>
</div>

{{-- ==========================================
     MODAL POP-UP KONFIRMASI
     ========================================== --}}
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-confirm-content">
            <div class="modal-header modal-header-custom">
                <div>
                    <h5 class="modal-title fw-bold" id="confirmModalLabel"><i class="fas fa-clipboard-check me-2"></i>Konfirmasi Pemesanan</h5>
                    <p class="mb-0 small text-white-50">Mohon periksa kembali data pesanan Anda.</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                
                {{-- Data Penyewa --}}
                <h6 class="fw-bold text-primary mb-3"><i class="fas fa-user-circle me-2"></i>Data Penyewa</h6>
                <div class="bg-light p-3 rounded-3 mb-4 small">
                    <div class="detail-row"><span class="detail-label">Nama Lengkap</span> <span class="detail-value">{{ Auth::guard('pelanggan')->user()->nama }}</span></div>
                    <div class="detail-row"><span class="detail-label">Email</span> <span class="detail-value">{{ Auth::guard('pelanggan')->user()->email }}</span></div>
                    <div class="detail-row"><span class="detail-label">No. Telepon</span> <span class="detail-value">{{ Auth::guard('pelanggan')->user()->no_telepon }}</span></div>
                </div>

                {{-- Detail Sewa --}}
                <h6 class="fw-bold text-primary mb-3"><i class="fas fa-car me-2"></i>Detail Sewa</h6>
                <div class="small">
                    <div class="detail-row"><span class="detail-label">Unit Mobil</span> <span class="detail-value">{{ $mobil->merek }} {{ $mobil->model }}</span></div>
                    <div class="detail-row"><span class="detail-label">Tanggal Sewa</span> <span class="detail-value text-primary" id="confirmTglSewa">-</span></div>
                    <div class="detail-row"><span class="detail-label">Tanggal Kembali</span> <span class="detail-value text-primary" id="confirmTglKembali">-</span></div>
                    <div class="detail-row"><span class="detail-label">Durasi Sewa</span> <span class="detail-value" id="confirmDurasi">-</span></div>
                </div>

                {{-- TOTAL HARGA & DISCLAIMER (BAGIAN YANG DITAMBAHKAN) --}}
                <div class="total-price-box">
                    <small class="text-uppercase fw-bold ls-1">Estimasi Total Biaya</small>
                    <h2 class="fw-bold mb-2" id="confirmTotal">Rp 0</h2>
                    
                    {{-- DISCLAIMER PEMBAYARAN --}}
                    <p class="small text-danger mb-0 fst-italic" style="font-size: 0.85rem; border-top: 1px dashed rgba(13, 110, 253, 0.3); padding-top: 10px; margin-top: 10px;">
                        <i class="fas fa-info-circle me-1"></i> *Pembayaran dilakukan saat mengambil kendaraan. Bukti transaksi akan dikirim ke email Anda.
                    </p>
                </div>

            </div>
            <div class="modal-footer border-0 bg-light p-3">
                <button type="button" class="btn btn-link text-muted text-decoration-none fw-bold" data-bs-dismiss="modal">Periksa Lagi</button>
                <button type="button" onclick="submitRealForm()" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                    Ya, Lanjutkan Pesanan
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function showConfirmation() {
        let tglSewa = document.getElementById('tgl_sewa').value;
        let tglKembali = document.getElementById('tgl_kembali').value;
        let hargaPerHari = document.getElementById('hargaPerHari').value;

        if (!tglSewa || !tglKembali) {
            alert("Harap isi Tanggal Mulai dan Tanggal Pengembalian terlebih dahulu!");
            return;
        }

        let date1 = new Date(tglSewa);
        let date2 = new Date(tglKembali);
        
        let diffTime = date2 - date1;
        let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

        if (diffDays === 0) diffDays = 1;
        
        if (diffDays < 0) {
            alert("Tanggal Kembali tidak boleh sebelum Tanggal Sewa!");
            return;
        }

        let totalHarga = diffDays * hargaPerHari;

        document.getElementById('confirmTglSewa').innerText = formatDateIndo(tglSewa);
        document.getElementById('confirmTglKembali').innerText = formatDateIndo(tglKembali);
        document.getElementById('confirmDurasi').innerText = diffDays + " Hari";
        document.getElementById('confirmTotal').innerText = formatRupiah(totalHarga);

        var myModal = new bootstrap.Modal(document.getElementById('confirmModal'));
        myModal.show();
    }

    function submitRealForm() {
        document.getElementById('formSewa').submit();
    }

    function formatRupiah(angka) {
        return "Rp " + new Intl.NumberFormat('id-ID').format(angka);
    }

    function formatDateIndo(dateString) {
        let date = new Date(dateString);
        let day = date.getDate().toString().padStart(2, '0');
        let month = (date.getMonth() + 1).toString().padStart(2, '0');
        let year = date.getFullYear();
        return `${day}/${month}/${year}`;
    }
</script>

@endsection