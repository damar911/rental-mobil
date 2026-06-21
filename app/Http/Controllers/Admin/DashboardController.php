<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mobil;
use App\Models\Sewa;
use Illuminate\Support\Facades\DB; // <--- JANGAN LUPA INI

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Data Kartu Atas
        $totalMobil = Mobil::count();
        $mobilTersedia = Mobil::where('status', 'Tersedia')->count();
        $sewaAktif = Sewa::where('status', 'Aktif')->count();

        // 2. Data Grafik (REVISI: Pakai 'total_tagihan')
        $pendapatanPerBulan = Sewa::select(
            DB::raw('MONTH(tanggal_sewa) as bulan'), 
            DB::raw('SUM(total_tagihan) as total') // Sesuai model kamu
        )
        ->whereYear('tanggal_sewa', date('Y'))
        ->where('status', 'Selesai') // Pastikan status 'Selesai' ada di DB, atau sesuaikan
        ->groupBy('bulan')
        ->pluck('total', 'bulan');

        $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $totalSewa = [];

        for ($i = 1; $i <= 12; $i++) {
            $totalSewa[] = isset($pendapatanPerBulan[$i]) ? $pendapatanPerBulan[$i] : 0;
        }

        // 3. Data Tabel Transaksi Terbaru (REVISI: Pakai relasi 'pelanggan')
        $transaksiTerbaru = Sewa::with(['mobil', 'pelanggan']) 
                                ->orderBy('id_sewa', 'desc') // Urutkan dari ID terakhir
                                ->take(5)
                                ->get();

        $pengembalianTelat = Sewa::with(['mobil', 'pelanggan'])
                        ->where('status', 'Aktif')
                        ->whereDate('tanggal_rencana_kembali', '<', now())
                        ->get();   
                        
        // --- TAMBAHAN BARU: STATISTIK MEREK (DONUT CHART) ---
        $dataMerek = Sewa::leftJoin('mobil', 'sewa.id_mobil', '=', 'mobil.id_mobil')
            ->select('mobil.merek', DB::raw('count(*) as total'))
            ->groupBy('mobil.merek')
            ->pluck('total', 'mobil.merek');

        // Pisahkan Key (Merek) dan Value (Jumlah) untuk Chart.js
        $merekLabels = $dataMerek->keys(); // Contoh: ['Toyota', 'Honda', 'Wuling']
        $merekData   = $dataMerek->values();               

        return view('admin.dashboard', compact(
            'totalMobil',
            'mobilTersedia',
            'sewaAktif',
            'bulan',
            'totalSewa',
            'transaksiTerbaru',
            'pengembalianTelat',
            'merekLabels',
            'merekData'
        ));
    }
}