
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Controllers\ResepObatController;
use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Konsultasi;
use App\Models\ResepObat;

Route::get('/', function () {
    return view('healthtech');
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'totalDokter'     => Dokter::count(),
        'totalPasien'     => Pasien::count(),
        'totalKonsultasi' => Konsultasi::count(),
        'totalResep'      => ResepObat::count(),
    ]);
})->name('dashboard');


// ===============================
// ROUTE CETAK PDF DATA PASIEN
// ===============================
Route::get('/pasien/cetak-pdf', [PasienController::class, 'cetakPdf'])
    ->name('pasien.cetakPdf');

// CRUD Pasien
Route::resource('pasien', PasienController::class);


// ===============================
// ROUTE CETAK PDF DATA DOKTER
// ===============================
Route::get('/dokter/cetak-pdf', [DokterController::class, 'cetakPdf'])
    ->name('dokter.cetakPdf');

// CRUD Dokter
Route::resource('dokter', DokterController::class);


// ===============================
// ROUTE CETAK PDF DATA KONSULTASI
// ===============================
Route::get('/konsultasi/cetak-pdf', [KonsultasiController::class, 'cetakPdf'])
    ->name('konsultasi.cetakPdf');

// CRUD Konsultasi
Route::resource('konsultasi', KonsultasiController::class);


// ===============================
// ROUTE CETAK PDF DATA RESEP OBAT
// ===============================
Route::get('/resep-obat/cetak-pdf', [ResepObatController::class, 'cetakPdf'])
    ->name('resep-obat.cetakPdf');

// CRUD Resep Obat
Route::resource('resep-obat', ResepObatController::class);
