<?php
namespace App\Http\Controllers;
use App\Models\Mobil;
use App\Models\Cabang;
use Illuminate\Http\Request;
class MobilController extends Controller
{
    /* ===================== INDEX ===================== */
    public function index(Request $request)
    {
        // Mulai Query
        $query = Mobil::with('cabang'); // Pastikan load relasi cabang
        // Logika Pencarian
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('merek', 'LIKE', "%{$search}%")
                ->orWhere('model', 'LIKE', "%{$search}%")
                ->orWhere('no_plat', 'LIKE', "%{$search}%");
            });
        }

        // Ambil data (Bisa pakai get() atau paginate())
        $mobil = $query->latest()->get(); 

        return view('admin.mobil.index', compact('mobil'));
    }

    /* ===================== CREATE ===================== */
    public function create()
    {
        $cabang = Cabang::all();
        return view('admin.mobil.create', compact('cabang'));
    }

    /* ===================== STORE ===================== */
    public function store(Request $request)
    {
        $request->validate([
            'id_cabang' => 'required|exists:cabang,id_cabang',
            'no_plat' => 'required',
            'merek' => 'required',
            'model' => 'required',
            'transmisi' => 'required',
            'tahun' => 'required',
            'warna' => 'required',
            'harga_sewa_per_hari' => 'required',
            'status' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:5120'
        ]);

        $data = $request->except('foto');

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $namaFoto = time().'_'.$foto->getClientOriginalName();
            $foto->move(public_path('uploads/mobil'), $namaFoto);
            $data['foto'] = $namaFoto;
        }

        Mobil::create($data);

        return redirect()
            ->route('admin.mobil.index')
            ->with('success', 'Mobil berhasil ditambahkan');
    }

    /* ===================== EDIT ===================== */
    public function edit($id_mobil)
    {
        $mobil = Mobil::findOrFail($id_mobil);
        $cabang = Cabang::all();

        return view('admin.mobil.edit', compact('mobil','cabang'));
    }

    /* ===================== UPDATE ===================== */
    public function update(Request $request, $id_mobil)
    {
        $mobil = Mobil::findOrFail($id_mobil);

        $request->validate([
            'id_cabang' => 'required|exists:cabang,id_cabang',
            'no_plat' => 'required',
            'merek' => 'required',
            'model' => 'required',
            'transmisi' => 'required',
            'tahun' => 'required',
            'warna' => 'required',
            'harga_sewa_per_hari' => 'required',
            'status' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->except('_token','_method','foto');

        // jika ganti foto
        if ($request->hasFile('foto')) {

            // hapus foto lama
            if ($mobil->foto && file_exists(public_path('uploads/mobil/'.$mobil->foto))) {
                unlink(public_path('uploads/mobil/'.$mobil->foto));
            }

            $foto = $request->file('foto');
            $namaFoto = time().'_'.$foto->getClientOriginalName();
            $foto->move(public_path('uploads/mobil'), $namaFoto);

            $data['foto'] = $namaFoto;
        }

        $mobil->update($data);

        return redirect()
            ->route('admin.mobil.index')
            ->with('success', 'Mobil berhasil diperbarui');
    }

    /* ===================== DESTROY ===================== */
    public function destroy($id_mobil)
    {
        $mobil = Mobil::findOrFail($id_mobil);

        if ($mobil->foto && file_exists(public_path('uploads/mobil/'.$mobil->foto))) {
            unlink(public_path('uploads/mobil/'.$mobil->foto));
        }

        $mobil->delete();

        return redirect()
            ->route('admin.mobil.index')
            ->with('success', 'Mobil berhasil dihapus');
    }
    
}
