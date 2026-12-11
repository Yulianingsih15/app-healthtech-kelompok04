
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Controllers\ResepObatController;

use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Konsultasi;
use App\Models\ResepObat;

// ===============================
// HALAMAN PUBLIK
// ===============================
Route::get('/', function () {
    return view('healthtech');
});

// ===============================
// LOGIN
// ===============================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.proses');
});

// ===============================
// LOGOUT
// ===============================
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ===============================
// HALAMAN WAJIB LOGIN
// ===============================
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard', [
            'totalDokter' => Dokter::count(),
            'totalPasien' => Pasien::count(),
            'totalKonsultasi' => Konsultasi::count(),
            'totalResep' => ResepObat::count(),
        ]);
    })->name('dashboard');

    // Pasien
    Route::get('/pasien/cetak-pdf', [PasienController::class, 'cetakPdf'])
        ->name('pasien.cetakPdf');

    Route::resource('pasien', PasienController::class);

    // Konsultasi
    Route::get('/konsultasi/cetak-pdf', [KonsultasiController::class, 'cetakPdf'])
        ->name('konsultasi.cetakPdf');

    Route::resource('konsultasi', KonsultasiController::class);

    // Resep Obat
    Route::get('/resep-obat/cetak-pdf', [ResepObatController::class, 'cetakPdf'])
        ->name('resep-obat.cetakPdf');

    Route::resource('resep-obat', ResepObatController::class);

    // Dokter: semua user dapat melihat
    Route::get('/dokter/cetak-pdf', [DokterController::class, 'cetakPdf'])
        ->name('dokter.cetakPdf');

    Route::get('/dokter', [DokterController::class, 'index'])
        ->name('dokter.index');
});

// ===============================
// KHUSUS ADMIN
// Tambah, edit, hapus data dokter
// ===============================
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('dokter', DokterController::class)
        ->except(['index', 'show']);
});
