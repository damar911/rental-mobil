<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Pelanggan;

class PelangganAuthController extends Controller
{
    public function loginForm()
    {
        if (Auth::guard('pelanggan')->check()) {
            return redirect()->route('pelanggan.dashboard');
        }
        
        return view('pelanggan.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::guard('pelanggan')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('pelanggan.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function registerForm()
    {
        if (Auth::guard('pelanggan')->check()) {
            return redirect()->route('pelanggan.dashboard');
        }
        
        return view('pelanggan.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:pelanggan,email',
            'password' => 'required|min:6|confirmed',
            'no_telepon' => 'required|string|max:20',
            'alamat' => 'required|string',
            'no_sim' => 'required|string|unique:pelanggan,no_sim',
            'no_ktp' => 'required|string|unique:pelanggan,no_ktp',
        ]);

        // Create pelanggan dengan password hashed
        $pelanggan = Pelanggan::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'no_telepon' => $validated['no_telepon'],
            'alamat' => $validated['alamat'],
            'no_sim' => $validated['no_sim'],
            'no_ktp' => $validated['no_ktp'],
        ]);

        // Auto login setelah registrasi
        Auth::guard('pelanggan')->login($pelanggan);

        return redirect()->route('pelanggan.dashboard')
            ->with('success', 'Registrasi berhasil! Selamat datang, ' . $pelanggan->nama . '!');
    }

    public function logout(Request $request)
    {
        Auth::guard('pelanggan')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('pelanggan.login.form');
    }
}