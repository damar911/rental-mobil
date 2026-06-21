<?php

namespace App\Http\Controllers;



namespace App\Http\Controllers;

use App\Models\Cabang;
use Illuminate\Http\Request;

class CabangController extends Controller
{
    public function index()
    {
        $cabang = Cabang::all();
        return view('admin.cabang.index', compact('cabang'));
    }

    public function create()
    {
        return view('admin.cabang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_cabang' => 'required',
            'alamat' => 'required',
            'kota' => 'required',
        ]);

        Cabang::create($request->all());

        return redirect()->route('admin.cabang.index')
            ->with('success','Cabang berhasil ditambahkan');
    }
}
