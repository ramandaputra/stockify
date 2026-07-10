<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\ResepController;

/*
|--------------------------------------------------------------------------
| 1. ROUTES UNTUK MENAMPILKAN HALAMAN (GET METHOD)
|--------------------------------------------------------------------------
*/

// Halaman Login (Akses utama)
Route::get('/', function () {
    return view('auth.login');
})->name('login');

// Halaman Kasir POS (Tempat jualan & pilih pembayaran)
Route::get('/kasir', function () {
    $menus = \App\Models\Menu::all();
    return view('kasir.index', compact('menus'));
})->name('kasir.index');

// Halaman Dashboard Owner & Absensi Karyawan
Route::get('/owner/dashboard', function () {
    $bahanBakus = \App\Models\BahanBaku::all();
    $absensis = \App\Models\Absensi::with('user')->whereDate('waktu_masuk', \Carbon\Carbon::today())->get();
    $totalPendapatan = \App\Models\Transaksi::whereDate('created_at', \Carbon\Carbon::today())->sum('total_bayar');
    $totalCup = \App\Models\DetailTransaksi::whereHas('transaksi', function($query) {
        $query->whereDate('created_at', \Carbon\Carbon::today());
    })->sum('qty');
    
    // Bahan menipis (< 200g or pcs)
    $bahanMenipisCount = \App\Models\BahanBaku::where('stok_sekarang', '<', 200)->count();
    $karyawanAktifCount = \App\Models\Absensi::whereDate('waktu_masuk', \Carbon\Carbon::today())->whereNull('waktu_keluar')->count();
    
    // Critical materials list
    $bahanKritis = \App\Models\BahanBaku::where('stok_sekarang', '<', 500)->get();

    return view('owner.dashboard', compact(
        'bahanBakus', 
        'absensis', 
        'totalPendapatan', 
        'totalCup', 
        'bahanMenipisCount', 
        'karyawanAktifCount',
        'bahanKritis'
    ));
})->name('owner.dashboard');

// Halaman Input Resep Menu
Route::get('/owner/resep', function () {
    $bahanBakus = \App\Models\BahanBaku::all();
    $menus = \App\Models\Menu::with('reseps.bahanBaku')->get();
    return view('owner.resep', compact('bahanBakus', 'menus'));
})->name('resep.index');

// Halaman Manajemen Stok & Riwayat Transaksi
Route::get('/stok', function () {
    $bahanBakus = \App\Models\BahanBaku::all();
    $transaksis = \App\Models\Transaksi::with(['kasir', 'details.menu'])->latest()->get();
    return view('stok.index', compact('bahanBakus', 'transaksis'));
})->name('stok.index');


/*
|--------------------------------------------------------------------------
| 2. ROUTES UNTUK MEMPROSES DATA / AKSI (POST METHOD)
|--------------------------------------------------------------------------
*/

// Auth Actions
Route::post('/login-pin', [AuthController::class, 'login'])->name('login.pin');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Absensi Actions
Route::post('/absensi/masuk', [AbsensiController::class, 'absenMasuk'])->name('absensi.masuk');
Route::post('/absensi/pulang', [AbsensiController::class, 'absenPulang'])->name('absensi.pulang');

// Kasir Actions (Proses transaksi & potong stok otomatis)
Route::post('/kasir/checkout', [KasirController::class, 'checkout'])->name('kasir.checkout');

// Owner Resep Actions (Simpan menu baru & racikan bahan)
Route::post('/owner/resep/simpan', [ResepController::class, 'simpanResep'])->name('resep.simpan');