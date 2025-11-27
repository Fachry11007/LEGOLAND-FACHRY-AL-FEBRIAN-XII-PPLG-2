<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DetailPenjualanController;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/dashboard');
    } else {
        return redirect('/login');
    }
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $totalPelanggan = \App\Models\ModelPelanggan::count();
        $totalPenjualan = \App\Models\ModelPenjualan::count();
        $totalPendapatan = \App\Models\ModelPenjualan::sum('total');
        $recentPenjualan = \App\Models\ModelPenjualan::with('pelanggan')->latest()->take(5)->get();
        return view('home.dashboard', compact('totalPelanggan', 'totalPenjualan', 'totalPendapatan', 'recentPenjualan'));
    })->name('dashboard');

    Route::resource('pelanggan', PelangganController::class);
    Route::resource('produk', ProdukController::class);
    Route::resource('penjualan', PenjualanController::class);

    // Detail Penjualan
    Route::get('detail_penjualan', [\App\Http\Controllers\DetailPenjualanController::class, 'index'])->name('detail_penjualan.index');
    Route::get('detail_penjualan/{id}', [\App\Http\Controllers\DetailPenjualanController::class, 'detail'])->name('detail_penjualan.detail');
    Route::get('detail_penjualan/{id}/struk', function($id) {
        // Dummy struk, bisa diganti dengan controller jika ingin generate PDF/print
        return 'Struk untuk detail penjualan ID: ' . $id;
    })->name('detail_penjualan.struk');
});

