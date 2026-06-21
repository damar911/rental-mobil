@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

@if($pengembalianTelat->count() > 0)
<div class="alert alert-danger shadow border-left-danger" role="alert">
    <h4 class="alert-heading"><i class="fas fa-exclamation-triangle"></i> Peringatan: Ada Mobil Telat Kembali!</h4>
    <p>Terdapat <strong>{{ $pengembalianTelat->count() }}</strong> transaksi yang lewat batas waktu.</p>
    <hr>
    <div class="row">
        @foreach($pengembalianTelat as $telat)
            <div class="col-md-4 mb-2">
                <div class="card bg-danger text-white shadow-sm">
                    <div class="card-body p-2">
                        <small class="font-weight-bold">{{ $telat->mobil->merek ?? 'Mobil' }} - {{ $telat->mobil->no_plat ?? '' }}</small><br>
                        <small><i class="fas fa-user"></i> {{ $telat->pelanggan->nama ?? 'Guest' }}</small><br>
                        <small>Harusnya kembali: {{ \Carbon\Carbon::parse($telat->tanggal_rencana_kembali)->format('d M Y') }}</small>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

<div class="row g-3">
    <div class="col-md-3">
        <div class="card shadow card-total-mobil">
            <div class="card-body">
                <h6>Total Mobil</h6>
                <h3>{{ $totalMobil }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow card-mobil-tersedia">
            <div class="card-body">
                <h6>Mobil Tersedia</h6>
                <h3>{{ $mobilTersedia }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow card-sewa-aktif">
            <div class="card-body">
                <h6>Sewa Aktif</h6>
                <h3>{{ $sewaAktif }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- layout grafik chart dan donut -->
<div class="row mt-4">
    
    <div class="col-lg-8 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Statistik Pendapatan Sewa</h6>
            </div>
            <div class="card-body">
                <div style="height: 300px; width: 100%;">
                    <canvas id="myAreaChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Merek Terlaris</h6>
            </div>
            <div class="card-body">
                <div style="height: 300px; width: 100%; position: relative;">
                    <canvas id="myPieChart"></canvas>
                </div>
                <div class="mt-4 text-center small">
                    <span class="mr-2">
                        <i class="fas fa-circle text-primary"></i> Data berdasarkan total penyewaan
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Transaksi Terbaru</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pelanggan</th>
                        <th>Mobil</th>
                        <th>Tanggal Sewa</th>
                        <th>Status</th>
                        <th>Total Tagihan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksiTerbaru as $sewa)
                    <tr>
                        <td>{{ $loop->iteration }}</td>                       
                        <td>{{ $sewa->pelanggan->nama ?? 'Data Hilang' }}</td>                      
                        <td>
                            {{ $sewa->mobil->merek ?? '-' }} {{ $sewa->mobil->model ?? '' }}
                            <br>
                            <small class="text-muted">{{ $sewa->mobil->no_plat ?? '' }}</small>
                        </td>                      
                        <td>{{ \Carbon\Carbon::parse($sewa->tanggal_sewa)->format('d M Y') }}</td>                        
                        <td>
                            @php
                                $status = strtolower(trim($sewa->status)); 
                            @endphp
                            @if($status == 'selesai')
                                <span class="badge badge-success bg-success">Selesai</span>                        
                            @elseif($status == 'aktif') 
                                <span class="badge badge-primary bg-primary">Aktif</span>                    
                            @elseif($status == 'pending') 
                                <span class="badge badge-warning bg-warning text-dark">Pending</span>                     
                            @else
                                <span class="badge badge-secondary bg-secondary">{{ $sewa->status }}</span>
                            @endif
                        </td>                     
                        <td>Rp {{ number_format($sewa->total_tagihan, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada transaksi sewa.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer text-center bg-white">
        <a href="{{ route('admin.sewa.index') }}" class="btn btn-sm btn-outline-primary">
            Lihat Semua Transaksi <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        
        // --- 1. CONFIG GRAFIK BATANG (YANG LAMA) ---
        var canvasKu = document.getElementById('myAreaChart');
        if (canvasKu) {
            var ctx = canvasKu.getContext('2d');
            var dataBulan = <?php echo json_encode($bulan); ?>;
            var dataPendapatan = <?php echo json_encode($totalSewa); ?>;
            new Chart(ctx, {
                type: 'bar', 
                data: {
                    labels: dataBulan,
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: dataPendapatan,
                        backgroundColor: '#4e73df',
                        hoverBackgroundColor: '#2e59d9',
                        borderColor: '#4e73df',
                        borderWidth: 1
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true } }
                }
            });
        }

        // --- 2. CONFIG GRAFIK DONUT (BARU) ---
        var canvasPie = document.getElementById('myPieChart');
        if (canvasPie) {
            var ctxPie = canvasPie.getContext('2d');
            
            // Ambil data dari Controller
            var labelMerek = <?php echo json_encode($merekLabels); ?>;
            var dataJumlah = <?php echo json_encode($merekData); ?>;

            new Chart(ctxPie, {
                type: 'doughnut', // Bisa ganti 'pie' kalau mau lingkaran penuh
                data: {
                    labels: labelMerek,
                    datasets: [{
                        data: dataJumlah,
                        backgroundColor: [
                            '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', 
                            '#858796', '#5a5c69', '#ffffff'
                        ],
                        hoverBackgroundColor: [
                            '#2e59d9', '#17a673', '#2c9faf', '#dda20a', '#be2617',
                            '#60616f', '#373840', '#f8f9fc'
                        ],
                        hoverBorderColor: "rgba(234, 236, 244, 1)",
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    tooltips: {
                        backgroundColor: "rgb(255,255,255)",
                        bodyFontColor: "#858796",
                        borderColor: '#dddfeb',
                        borderWidth: 1,
                        xPadding: 15,
                        yPadding: 15,
                        displayColors: false,
                        caretPadding: 10,
                    },
                    legend: {
                        display: true,
                        position: 'bottom'
                    },
                    cutoutPercentage: 70, // Ini yang bikin bolong tengahnya (Donut)
                },
            });
        }
    });
</script>

@endsection