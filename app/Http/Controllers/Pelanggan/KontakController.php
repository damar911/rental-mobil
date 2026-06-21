<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Mail\KontakMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class KontakController extends Controller
{
    public function index()
    {
        return view('pelanggan.kontak');
    }

    public function kirim(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email',
            'pesan' => 'required|string|max:1000',
        ]);

        $data = $request->only('nama', 'email', 'pesan');

        Mail::to('dimasdaludamara@gmail.com')->send(new KontakMail($data));

        return back()->with('success', 'Pesan berhasil dikirim ke admin!');
    }


}
