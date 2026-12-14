<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HasilSAWController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\RekomendasiBeasiswaController;
use App\Http\Controllers\BeasiswaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index']);

// ==========================================
// RUTE PENDAFTAR (Akun & Form)
// ==========================================
// 1. Menampilkan & Memproses Form Login Pendaftar
Route::get('/login-pendaftar', function () {
    return view('login-pendaftar');
});
Route::post('/login-pendaftar', [PendaftaranController::class, 'authenticate']); 

// 2. Menampilkan & Memproses Form Daftar Akun Baru
Route::get('/daftar-akun', function () {
    return view('daftar-akun');
});
Route::post('/daftar-akun', [PendaftaranController::class, 'storeAkun']);

// 3. Form Pendaftaran & Halaman Pendaftar (HANYA BISA DIAKSES JIKA SUDAH LOGIN)
Route::middleware(['auth'])->group(function () {
    Route::get('/daftar', [PendaftaranController::class, 'index']); 
    Route::post('/daftar', [PendaftaranController::class, 'store']); 
    
    // TAMBAHAN: Rute untuk Simpan Draft
    Route::post('/simpan-draft', [PendaftaranController::class, 'simpanDraft'])->name('simpan.draft');

    // Rekomendasi beasiswa (SAW) untuk calon mahasiswa
    Route::post('/rekomendasi-beasiswa', [RekomendasiBeasiswaController::class, 'hitung'])->name('rekomendasi.beasiswa');
    
    // Halaman Dashboard Pendaftar
    Route::get('/hasil', [PendaftaranController::class, 'hasil']);

    // Halaman pratinjau formulir
    Route::get('/detail-pendaftaran', [PendaftaranController::class, 'detailPendaftaran'])->name('detail.pendaftaran');
    
    // TAMBAHAN: Rute Cetak Formulir PDF
    Route::get('/cetak-formulir', [PendaftaranController::class, 'cetakFormulir'])->name('cetak.formulir');

    // TAMBAHAN: Rute Halaman Pembayaran
    Route::get('/pembayaran', [PendaftaranController::class, 'halamanPembayaran'])->name('pembayaran');
    Route::post('/upload-bukti-bayar', [PendaftaranController::class, 'uploadBuktiBayar'])->name('upload.bukti');
    
    Route::post('/logout-pendaftar', [LoginController::class, 'logoutPendaftar'])->name('logout.pendaftar');
});

// ==========================================
// RUTE ADMIN (KHUSUS PANITIA PMB)
// ==========================================
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index']);
    Route::get('/detail/{id}', [AdminController::class, 'detail'])->name('detail-siswa');
    Route::put('/editdata/{id}', [AdminController::class, 'editData']);
    Route::put('/updatedata/{id}', [AdminController::class, 'dataUpdate']);
    Route::get('/hapusdata/{id}', [PendaftaranController::class, 'hapusData']);
    Route::get('/mendaftar', [AdminController::class, 'mendaftar']);
    Route::post('/mendaftar/store', [AdminController::class, 'mendaftarStore']);
    Route::get('/diterima', [AdminController::class, 'diterima']);
    Route::get('/gagal', [AdminController::class, 'gagal']);
    Route::get('/tambahdata', [AdminController::class, 'tambahData']);
    Route::get('/kategori/edit/{id}', [HasilSAWController::class, 'kategoriEdit']);
    Route::put('/kategori/store/{id}', [HasilSAWController::class, 'kategoriStore']);
    Route::get('/penilaian', [AdminController::class, 'penilaian']);
    Route::get('/kategori', [HasilSAWController::class, 'kategori']);
    Route::get('/perhitungan', [HasilSAWController::class, 'normalisasi']);
    Route::get('/rank', [HasilSAWController::class, 'index']);

    // Export data pendaftar ke Excel
    Route::get('/export-pendaftar', [AdminController::class, 'exportPendaftar'])->name('admin.export');

    // Verifikasi Pembayaran
    Route::get('/pembayaran', [AdminController::class, 'pembayaran'])->name('admin.pembayaran');
    Route::post('/pembayaran/verifikasi/{id}', [AdminController::class, 'verifikasiPembayaran'])->name('admin.verifikasi.pembayaran');

    // TAMBAHAN: Export data pembayaran ke Excel
    Route::get('/export-pembayaran', [AdminController::class, 'exportPembayaran'])->name('admin.export.pembayaran');

    // Pengaturan Beasiswa (SAW)
    Route::get('/beasiswa', [BeasiswaController::class, 'index']);
    Route::put('/beasiswa/{id}', [BeasiswaController::class, 'update']);
    Route::put('/beasiswa/{id}/syarat', [BeasiswaController::class, 'syarat']);
});

// ==========================================
// RUTE LOGIN ADMIN / PANITIA PMB
// ==========================================
Route::get('/login', [LoginController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout']);

// ==========================================
// RUTE BANTUAN / LAINNYA
// ==========================================
Route::get('reset', function () {
    Artisan::call('route:clear');
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('config:cache');
});

Route::get('/pemberkasan', function () { return view('pemberkasan'); });
Route::get('/alur-pendaftaran', function () { return view('alur-pendaftaran'); });
Route::get('/biaya-kuliah', function () { return view('biaya-kuliah'); });
Route::get('/beasiswa', function () { return view('beasiswa'); });
Route::get('/program-studi', function () { return view('program-studi'); });

Route::get('reset-migrasi', function () {
    Artisan::call('migrate:rollback', ['--step' => 1]);
    Artisan::call('migrate');
    return 'Migrasi berhasil di-reset!';
});