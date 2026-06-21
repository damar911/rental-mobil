<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Sewa;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function bySewa($id_sewa)
    {
        $sewa = Sewa::with(['pelanggan','mobil','pembayaran'])
            ->findOrFail($id_sewa);

        return view('admin.pembayaran.index', compact('sewa'));
    }

    public function create($id_sewa)
    {
        $sewa = Sewa::findOrFail($id_sewa);
        return view('admin.pembayaran.create', compact('sewa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_sewa' => 'required|exists:sewa,id_sewa',
            'tanggal_bayar' => 'required|date',
            'jumlah_bayar' => 'required|numeric|min:0',
            'metode_pembayaran' => 'required',
            'jenis_pembayaran' => 'required|in:dp,lunas,denda'
        ]);

        $status = match ($request->jenis_pembayaran) {
            'lunas' => 'Lunas',
            'dp' => 'DP',
            'denda' => 'Pending',
        };

        Pembayaran::create([
            'id_sewa' => $request->id_sewa,
            'tanggal_bayar' => $request->tanggal_bayar,
            'jumlah_bayar' => $request->jumlah_bayar,
            'metode_pembayaran' => $request->metode_pembayaran,
            'jenis_pembayaran' => $request->jenis_pembayaran,
            'status_pembayaran' => $status
        ]);

        $sewa = Sewa::find($request->id_sewa);

        $totalBayarSewa = Pembayaran::where('id_sewa',$sewa->id_sewa)
            ->whereIn('jenis_pembayaran',['dp','lunas'])
            ->sum('jumlah_bayar');

        if ($totalBayarSewa >= $sewa->total_tagihan) {
            $sewa->update(['status' => 'Selesai']);
        }

        return redirect()
            ->route('admin.pembayaran.bySewa',$request->id_sewa)
            ->with('success','Pembayaran berhasil disimpan');
    }
    public function edit($id)
    {
        $pembayaran = Pembayaran::with([
            'sewa.pelanggan',
            'sewa.mobil'
        ])->findOrFail($id);

        return view('admin.pembayaran.edit', compact('pembayaran'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal_bayar' => 'required|date',
            'jumlah_bayar' => 'required|numeric|min:0',
            'metode_pembayaran' => 'required',
            'jenis_pembayaran' => 'required|in:dp,lunas,denda',
        ]);
    
        $pembayaran = Pembayaran::findOrFail($id);
    
        // =============================
        // TENTUKAN STATUS PEMBAYARAN
        // =============================
        $status = 'Pending';
    
        if ($request->jenis_pembayaran === 'dp') {
            $status = 'DP';
        }
    
        if (in_array($request->jenis_pembayaran, ['lunas','denda'])) {
            $status = 'Lunas';
        }
    
        $pembayaran->update([
            'tanggal_bayar' => $request->tanggal_bayar,
            'jumlah_bayar' => $request->jumlah_bayar,
            'metode_pembayaran' => $request->metode_pembayaran,
            'jenis_pembayaran' => $request->jenis_pembayaran,
            'status_pembayaran' => $status,
        ]);
    
        // =============================
        // HITUNG ULANG TOTAL PEMBAYARAN
        // =============================
        $sewa = Sewa::with('pembayaran')->findOrFail($pembayaran->id_sewa);
    
        $totalBayar = $sewa->pembayaran
            ->whereIn('jenis_pembayaran', ['dp','lunas','denda'])
            ->sum('jumlah_bayar');
    
        $totalHarusBayar = $sewa->total_tagihan + $sewa->denda;
    
        // =============================
        // 🔥 PAKSA STATUS SELESAI
        // =============================
        if ($totalBayar >= $totalHarusBayar) {
            $sewa->update([
                'status' => 'Selesai'
            ]);
    
            // Mobil otomatis tersedia
            $sewa->mobil->update(['status' => 'Tersedia']);
        }
    
        return redirect()
            ->route('admin.pembayaran.bySewa', $sewa->id_sewa)
            ->with('success', 'Pembayaran berhasil diperbarui');
    }
    

    
    public function destroy($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $idSewa = $pembayaran->id_sewa;
        $pembayaran->delete();

        return redirect()
            ->route('admin.pembayaran.bySewa',$idSewa)
            ->with('success','Pembayaran dihapus');
    }
}
