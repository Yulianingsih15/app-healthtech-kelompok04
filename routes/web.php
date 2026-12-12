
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

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

// Semua pengguna diarahkan ke login terlebih dahulu
Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.proses');

});

/*
|--------------------------------------------------------------------------
| HALAMAN WAJIB LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD - ADMIN (YULIA)
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {

        Route::get('/dashboard', function () {
            return view('dashboard', [
                'totalDokter' => Dokter::count(),
                'totalPasien' => Pasien::count(),
                'totalKonsultasi' => Konsultasi::count(),
                'totalResep' => ResepObat::count(),
            ]);
        })->name('dashboard');

    });

    /*
    |--------------------------------------------------------------------------
    | DATA PASIEN DAN DOKTER - ADMIN & USER 1 (IKHSAN)
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,user1')->group(function () {

        Route::get('/pasien/cetak-pdf', [PasienController::class, 'cetakPdf'])
            ->name('pasien.cetakPdf');

        Route::resource('pasien', PasienController::class);

        Route::get('/dokter/cetak-pdf', [DokterController::class, 'cetakPdf'])
            ->name('dokter.cetakPdf');

        Route::resource('dokter', DokterController::class);

    });

    /*
    |--------------------------------------------------------------------------
    | KONSULTASI DAN RESEP OBAT - ADMIN & USER 2 (GINTING)
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,user2')->group(function () {

        Route::get('/konsultasi/cetak-pdf', [KonsultasiController::class, 'cetakPdf'])
            ->name('konsultasi.cetakPdf');

        Route::resource('konsultasi', KonsultasiController::class);

        Route::get('/resep-obat/cetak-pdf', [ResepObatController::class, 'cetakPdf'])
            ->name('resep-obat.cetakPdf');

        Route::resource('resep-obat', ResepObatController::class);

    });

});
