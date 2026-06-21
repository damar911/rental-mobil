<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sewa;
use App\Models\Pelanggan;
use App\Models\Mobil;
use App\Models\Karyawan;
use App\Models\Cabang;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SewaController extends Controller
{
    public function index(Request $request)
    {
        // Load relasi agar query ringan
        $query = Sewa::with(['mobil', 'pelanggan', 'karyawan']);

        if ($request->has('search')) {
            $search = $request->search;
            
            $query->where(function($q) use ($search) {
                // 1. Cari berdasarkan Nama Pelanggan
                $q->whereHas('pelanggan', function($p) use ($search) {
                    $p->where('nama', 'LIKE', "%{$search}%");
                })
                // 2. Cari berdasarkan Mobil (Merek, Model, atau Plat)
                ->orWhereHas('mobil', function($m) use ($search) {
                    $m->where('merek', 'LIKE', "%{$search}%")
                    ->orWhere('model', 'LIKE', "%{$search}%")
                    ->orWhere('no_plat', 'LIKE', "%{$search}%");
                })
                // 3. Cari berdasarkan Status
                ->orWhere('status', 'LIKE', "%{$search}%");
            });
        }

        $sewa = $query->latest()->get();

        return view('admin.sewa.index', compact('sewa'));
    }

    public function getMobilByCabang($id)
    {
        return Mobil::where('id_cabang', $id)
            ->whereIn('status', ['Tersedia','Disewa'])
            ->get();
    }

    public function getKaryawanByCabang($id)
    {
        return Karyawan::where('id_cabang', $id)->get();
    }

    public function create()
    {
        return view('admin.sewa.create', [
            'pelanggan' => Pelanggan::all(),
            'cabang' => Cabang::all(),
            'mobil' => [],
            'karyawan' => []
        ]);
    }

    public function show($id)
    {
        $sewa = Sewa::with(['pelanggan','mobil','karyawan','pembayaran'])
            ->findOrFail($id);

        $totalTagihan = $sewa->total_tagihan + $sewa->denda;

        return view('admin.sewa.show', compact('sewa','totalTagihan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required',
            'id_mobil' => 'required',
            'id_karyawan' => 'required',
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_sewa'
        ]);

        $mobil = Mobil::findOrFail($request->id_mobil);

        $lama = Carbon::parse($request->tanggal_sewa)
            ->diffInDays($request->tanggal_kembali);

        $total = $lama * $mobil->harga_sewa_per_hari;

        Sewa::create([
            'id_pelanggan' => $request->id_pelanggan,
            'id_mobil' => $request->id_mobil,
            'id_karyawan' => $request->id_karyawan,
            'tanggal_sewa' => $request->tanggal_sewa,
            'tanggal_rencana_kembali' => $request->tanggal_kembali,
            'lama_sewa' => $lama,
            'total_tagihan' => $total,
            'denda' => 0,
            'status' => 'Aktif'
        ]);

        $mobil->update(['status' => 'Disewa']);

        return redirect()->route('admin.sewa.index')
            ->with('success', 'Sewa berhasil ditambahkan');
    }

    public function edit($id_sewa)
    {
        $sewa = Sewa::findOrFail($id_sewa);
    
        $cabang = Cabang::all();
        $pelanggan = Pelanggan::all();
        $mobil = Mobil::where('id_cabang', $sewa->mobil->id_cabang)->get();
        $karyawan = Karyawan::where('id_cabang', $sewa->mobil->id_cabang)->get();
    
        return view('admin.sewa.edit', compact(
            'sewa',
            'cabang',
            'pelanggan',
            'mobil',
            'karyawan'
        ));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
    'status_sewa' => 'required|in:Pending,Aktif,Selesai,Dibatalkan'
    ]);
        $sewa = Sewa::with('mobil')->findOrFail($id);

        // =============================
        // HITUNG DENDA
        // =============================
        $denda = 0;

        if ($request->tanggal_aktual_kembali) {
            $rencana = Carbon::parse($sewa->tanggal_rencana_kembali);
            $aktual = Carbon::parse($request->tanggal_aktual_kembali);

            if ($aktual->gt($rencana)) {
                $hariTelat = $rencana->diffInDays($aktual);
                $denda = $hariTelat * 100000; // tarif denda per hari
            }
        }

        // =============================
        // UPDATE SEWA
        // =============================
        $sewa->update([
            'tanggal_aktual_kembali' => $request->tanggal_aktual_kembali,
            'denda' => $denda,
            'status' => $request->status_sewa
        ]);

        // JIKA SELESAI / DIBATALKAN
        if (in_array($request->status_sewa, ['Selesai','Dibatalkan'])) {
            $sewa->mobil->update(['status' => 'Tersedia']);
        }

        return redirect()
            ->route('admin.sewa.index')
            ->with('success', 'Sewa berhasil diperbarui');
    }

    // =============================
    // APPROVE SEWA (dari pelanggan)
    // =============================
    public function approve($id)
    {
        $sewa = Sewa::findOrFail($id);
        $mobil = Mobil::findOrFail($sewa->id_mobil);

        $lama = Carbon::parse($sewa->tgl_sewa)->diffInDays($sewa->tgl_kembali);
        $total = $lama * $mobil->harga_sewa_per_hari;

        $sewa->update([
            'tanggal_sewa' => $sewa->tgl_sewa,
            'tanggal_rencana_kembali' => $sewa->tgl_kembali,
            'lama_sewa' => $lama,
            'total_tagihan' => $total,
            'status' => 'Aktif'
        ]);

        $mobil->update(['status' => 'Disewa']);
        

        return redirect()->route('admin.sewa.index')
            ->with('success', 'Sewa berhasil disetujui');
    }

    // =============================
    // REJECT SEWA (tolak pengajuan)
    // =============================
   public function reject($id)
{
    $sewa = Sewa::findOrFail($id);
    $sewa->update(['status' => 'Dibatalkan']);
    $sewa->mobil->update(['status' => 'Tersedia']); // penting

    return redirect()->route('admin.sewa.index')
        ->with('success', 'Sewa berhasil ditolak');
}

    public function destroy($id)
    {
        $sewa = Sewa::findOrFail($id);
        $sewa->pembayaran()->delete();
        $sewa->mobil->update(['status'=>'Tersedia']);
        $sewa->delete();

        return redirect()->route('admin.sewa.index')
            ->with('success','Sewa berhasil dihapus');
    }
}