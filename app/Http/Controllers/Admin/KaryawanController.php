<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use App\Models\Cabang;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    public function index(Request $request)
    {
        // Load relasi 'cabang' (jika ada) agar efisien
        // Hapus ::with('cabang') jika karyawan tidak punya relasi ke cabang
        $query = Karyawan::with('cabang');
        // Logika Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'LIKE', "%{$search}%")
                    ->orWhere('jabatan', 'LIKE', "%{$search}%");
            });
        }

        $karyawan = $query->latest()->get();

        return view('admin.karyawan.index', compact('karyawan'));
    }
    public function create()
    {
        $cabang = Cabang::all();
        return view('admin.karyawan.create', compact('cabang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'id_cabang' => 'required',
            'jabatan' => 'required',
            'no_telepon' => 'required'
        ]);

        Karyawan::create($request->all());

        return redirect()->route('admin.karyawan.index')
            ->with('success', 'Karyawan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $cabang = Cabang::all();

        return view('admin.karyawan.edit', compact('karyawan', 'cabang'));
    }

    public function update(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id);

        $karyawan->update($request->all());

        return redirect()->route('admin.karyawan.index')
            ->with('success', 'Karyawan berhasil diupdate');
    }

    public function destroy($id)
    {
        Karyawan::findOrFail($id)->delete();

        return redirect()->route('admin.karyawan.index')
            ->with('success', 'Karyawan berhasil dihapus');
    }
}
