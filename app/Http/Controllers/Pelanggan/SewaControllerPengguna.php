<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mobil;
use App\Models\Sewa;
use App\Models\Cabang;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail; 

// Panggil KEDUA Mailable Class
use App\Mail\BuktiSewaMail;   // Untuk Pelanggan
use App\Mail\NotifAdminMail;  // Untuk Admin (BARU)

class SewaControllerPengguna extends Controller
{

    // Di dalam method yang menampilkan halaman sewa lengkap
    public function all(Request $request)
    {
        $query = Mobil::query();
        // Filter Cabang (Logika Backend)
        if ($request->has('cabang') && $request->cabang != '') {
            $query->where('id_cabang', $request->cabang);
        }

        // Filter Lainnya (Transmisi, Tahun, Merek - Biarkan kode lama Anda)
        if ($request->has('search') && $request->search != '') {
            $query->where('merek', 'like', '%' . $request->search . '%')
                ->orWhere('model', 'like', '%' . $request->search . '%');
        }
        if ($request->has('transmisi') && $request->transmisi != '') {
            $query->where('transmisi', $request->transmisi);
        }
        if ($request->has('tahun') && $request->tahun != '') {
            $query->where('tahun', $request->tahun);
        }
        if ($request->has('merek') && $request->merek != '') {
            $query->where('merek', $request->merek);
        }

        $mobils = $query->with('cabang')->get(); // Gunakan with('cabang') agar relasi terbaca

        // Data untuk Dropdown Filter
        $daftarTransmisi = Mobil::select('transmisi')->distinct()->get();
        $daftarTahun = Mobil::select('tahun')->distinct()->get();
        $daftarMerek = Mobil::select('merek')->distinct()->get();
        
        // === BAGIAN INI YANG MEMBUAT DROPDOWN CABANG MUNCUL ===
        $daftarCabang = Cabang::all(); // Mengambil semua data dari tabel 'cabang'

        return view('pelanggan.sewa.sewa_lengkap', compact(
            'mobils', 
            'daftarTransmisi', 
            'daftarTahun', 
            'daftarMerek', 
            'daftarCabang' 
        ));
    }

    public function create($id)
    {
        $mobil = Mobil::findOrFail($id);
        return view('pelanggan.sewa.create', compact('mobil'));
    }

    public function store(Request $request)
    {
        // 1. VALIDASI
        $request->validate([
            'id_mobil' => 'required',
            'tgl_sewa' => 'required|date',
            'tgl_kembali' => 'required|date|after_or_equal:tgl_sewa' 
        ]);

        // 2. HITUNG DURASI
        $tgl_sewa = \Carbon\Carbon::parse($request->tgl_sewa);
        $tgl_kembali = \Carbon\Carbon::parse($request->tgl_kembali);

        $lama = $tgl_sewa->diffInDays($tgl_kembali);

        // Jika sewa dan kembali di hari yang sama, hitung 1 hari
        if ($lama == 0) {
            $lama = 1;
        }

        $mobil = Mobil::findOrFail($request->id_mobil);
        $total = $lama * $mobil->harga_sewa_per_hari;

        // 3. SIMPAN KE DATABASE
        $sewa = Sewa::create([
            'id_mobil' => $request->id_mobil,
            'id_pelanggan' => Auth::guard('pelanggan')->id(),
            'tanggal_sewa' => $request->tgl_sewa,
            'tanggal_rencana_kembali' => $request->tgl_kembali,
            'lama_sewa' => $lama,
            'total_tagihan' => $total,
            'status' => 'Pending'
        ]);

        // 4. KIRIM EMAIL (PELANGGAN & ADMIN)
        $user = Auth::guard('pelanggan')->user();

        // Siapkan data detail untuk email
        $details = [
            'nama_pelanggan' => $user->nama,
            'mobil' => $mobil->merek . ' ' . $mobil->model,
            'tgl_sewa' => $request->tgl_sewa,
            'tgl_kembali' => $request->tgl_kembali,
            'lama_sewa' => $lama,
            'total_tagihan' => $total,
            'status' => 'Pending'
        ];

        try {
            // A. Kirim Bukti ke User (Penyewa)
            Mail::to($user->email)->send(new BuktiSewaMail($details));
         
            
        } catch (\Exception $e) {
        }

        // 5. REDIRECT
        return redirect()
            ->route('pelanggan.dashboard')
            ->with('success', 'Pengajuan sewa berhasil! Bukti telah dikirim ke email Anda & Admin.');
    }
}