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

Route::resource('pasien', PasienController::class);
Route::resource('dokter', DokterController::class);
Route::resource('konsultasi', KonsultasiController::class);
Route::resource('resep-obat', ResepObatController::class);