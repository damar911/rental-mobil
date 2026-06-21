<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mobil; 

class DashboardPelanggan extends Controller
{
    public function index()
    {
        $mobils = Mobil::with(['cabang', 'sewa' => function($query) {
            $query->where('status', 'Aktif');
        }])->take(6)->get();

        foreach ($mobils as $mobil) {
            if ($mobil->sewa->count() > 0) {
                $mobil->status = 'Disewa';
            }
        }

        return view('pelanggan.dashboard', compact('mobils'));
    }

    /**
     * FUNGSI MENAMPILKAN SEMUA MOBIL + FITUR SEARCH
     */
    public function allMobil(Request $request)
    {
        // Mengambil daftar merek dan tahun yang unik langsung dari tabel mobil
        $daftarMerek = Mobil::select('merek')->distinct()->orderBy('merek', 'asc')->get();
        $daftarTahun = Mobil::select('tahun')->distinct()->orderBy('tahun', 'desc')->get();
        // Mengambil opsi transmisi yang tersedia
        $daftarTransmisi = Mobil::select('transmisi')->distinct()->whereNotNull('transmisi')->get();

        $query = Mobil::with(['cabang', 'sewa' => function($q) {
            $q->where('status', 'Aktif');
        }]);

        // Logika Filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('merek', 'like', "%{$search}%")
                ->orWhere('model', 'like', "%{$search}%");
            });
        }

        if ($request->filled('transmisi')) {
            $query->where('transmisi', $request->transmisi);
        }

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        if ($request->filled('merek')) {
            $query->where('merek', $request->merek);
        }

        $mobils = $query->get();

        foreach ($mobils as $mobil) {
            if ($mobil->sewa->count() > 0) {
                $mobil->status = 'Disewa';
            }
        }

        return view('pelanggan.sewa_lengkap', compact('mobils', 'daftarMerek', 'daftarTahun', 'daftarTransmisi'));
    }
    public function tentang()
    {
        // Mengarahkan ke file resources/views/pelanggan/tentang.blade.php
        return view('pelanggan.tentang');
    }
}