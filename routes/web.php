<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MobilController;
use App\Http\Controllers\CabangController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\SewaController;
use App\Http\Controllers\Admin\KaryawanController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Pelanggan\DashboardPelanggan;
use App\Http\Controllers\Auth\PelangganAuthController;
use App\Http\Controllers\Pelanggan\SewaControllerPengguna;
use App\Http\Controllers\Pelanggan\KontakController;
use App\Http\Controllers\Pelanggan\TentangController;

// =====================
// FIX: DEFAULT LOGIN ROUTE (PENTING!)
// =====================
Route::get('/login', function () {
    // Untuk request admin, redirect ke admin login
    if (request()->is('admin/*') || request()->is('admin')) {
        return redirect()->route('admin.login.form');
    }
    // Default ke pelanggan login
    return redirect()->route('pelanggan.login.form');
})->name('login');

Route::post('/login', function () {
    if (request()->is('admin/*') || request()->is('admin')) {
        return redirect()->route('admin.login');
    }
    return redirect()->route('pelanggan.login');
});

// =====================
// ROOT → DASHBOARD PELANGGAN
// =====================
Route::get('/', function () {
    return redirect()->route('pelanggan.dashboard');
})->name('home');

// =====================
// AUTH ADMIN (Terpisah Jelas)
// =====================
Route::get('/admin/login', [AuthController::class, 'loginForm'])
    ->name('admin.login.form');

Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('admin.login');

Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->name('admin.logout');

// =====================
// AUTH PELANGGAN (Terpisah Jelas)
// =====================
Route::prefix('pelanggan')->name('pelanggan.')->group(function () {
    Route::get('/login', [PelangganAuthController::class, 'loginForm'])
        ->name('login.form');
    
    Route::post('/login', [PelangganAuthController::class, 'login'])
        ->name('login');
    
    Route::get('/register', [PelangganAuthController::class, 'registerForm'])
        ->name('register.form');
    
    Route::post('/register', [PelangganAuthController::class, 'register'])
        ->name('register');
    
    Route::post('/logout', [PelangganAuthController::class, 'logout'])
        ->name('logout');
});

// =====================
// ADMIN AREA (Harus Login sebagai Admin)
// =====================
Route::middleware('auth:web')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    
    Route::resource('mobil', MobilController::class);
    Route::resource('cabang', CabangController::class)->except(['show']);
    Route::resource('karyawan', KaryawanController::class);
    Route::resource('pelanggan', PelangganController::class);
    Route::resource('sewa', SewaController::class);

    //persetujuan sewa
    Route::put('/admin/sewa/{id}/approve', [SewaController::class, 'approve'])->name('admin.sewa.approve');
    Route::put('/admin/sewa/{id}/reject', [SewaController::class, 'reject'])->name('admin.sewa.reject');

    // AJAX
    Route::get('/ajax/mobil/{id}', [SewaController::class, 'getMobilByCabang']);
    Route::get('/ajax/karyawan/{id}', [SewaController::class, 'getKaryawanByCabang']);

    // PEMBAYARAN
    Route::get('sewa/{id_sewa}/pembayaran', [PembayaranController::class, 'bySewa'])->name('pembayaran.bySewa');
    Route::get('sewa/{id_sewa}/pembayaran/create', [PembayaranController::class, 'create'])->name('pembayaran.create');
    Route::get('pembayaran/{id}/edit', [PembayaranController::class, 'edit'])->name('pembayaran.edit');
    Route::put('pembayaran/{id}', [PembayaranController::class, 'update'])->name('pembayaran.update');
    Route::delete('pembayaran/{id}', [PembayaranController::class, 'destroy'])->name('pembayaran.destroy');
    Route::post('pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
});

// =====================
// PELANGGAN AREA (Bisa diakses tanpa login untuk lihat mobil)
// =====================
Route::prefix('pelanggan')->name('pelanggan.')->group(function () {
    // Dashboard bisa dilihat tanpa login (tapi tombol sewa akan redirect ke login)
    Route::get('/dashboard', [DashboardPelanggan::class, 'index'])
        ->name('dashboard');
    
        Route::get('/kontak', [KontakController::class, 'index'])
        ->name('kontak');
        Route::post('/kontak/kirim', [KontakController::class, 'kirim'])->name('kontak.kirim');

        Route::get('/tentang', [TentangController::class, 'index'])
        ->name('tentang');

        // Tambahkan ini di dalam prefix('pelanggan')
        Route::get('/daftar-mobil', [DashboardPelanggan::class, 'allMobil'])->name('sewa.all');
        Route::get('/tentang', [TentangController::class, 'index'])->name('tentang');
        Route::get('/profil-perusahaan', [DashboardPelanggan::class, 'tentang'])->name('profil');

        //route sewa
         Route::get('/sewa', [SewaControllerPengguna::class, 'index'])
        ->name('sewa.index');

    // Routes yang butuh login pelanggan
    Route::middleware('auth:pelanggan')->group(function () {
        Route::get('/sewa/{id}', [SewaControllerPengguna::class, 'create'])
            ->name('sewa.create');
        
        Route::post('/sewa', [SewaControllerPengguna::class, 'store'])
            ->name('sewa.store');
    });
});