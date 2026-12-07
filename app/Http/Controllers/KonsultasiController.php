<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Konsultasi;
use App\Models\Pasien;
use App\Models\Dokter;
use Barryvdh\DomPDF\Facade\Pdf;

class KonsultasiController extends Controller
{
    // Menampilkan seluruh data konsultasi
    public function index()
    {
        $konsultasis = Konsultasi::with(['pasien', 'dokter'])
            ->latest()
            ->get();

        return view('konsultasi.index', compact('konsultasis'));
    }

    // Menampilkan form tambah konsultasi
    public function create()
    {
        $pasiens = Pasien::all();
        $dokters = Dokter::all();

        return view('konsultasi.create', compact('pasiens', 'dokters'));
    }

    // Menyimpan data konsultasi
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pasien_id' => 'required|exists:pasien,id',
            'dokter_id' => 'required|exists:dokter,id',
            'tanggal_konsultasi' => 'required|date',
            'keluhan' => 'required|string',
        ]);

        Konsultasi::create($validated);

        return redirect()->route('konsultasi.index')
            ->with('success', 'Data konsultasi berhasil ditambahkan.');
    }

    // Menampilkan form edit konsultasi
    public function edit($id)
    {
        $konsultasi = Konsultasi::with(['pasien', 'dokter'])
            ->findOrFail($id);

        $pasiens = Pasien::all();
        $dokters = Dokter::all();

        return view('konsultasi.edit', compact(
            'konsultasi',
            'pasiens',
            'dokters'
        ));
    }

    // Memperbarui data konsultasi
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'pasien_id' => 'required|exists:pasien,id',
            'dokter_id' => 'required|exists:dokter,id',
            'tanggal_konsultasi' => 'required|date',
            'keluhan' => 'required|string',
        ]);

        $konsultasi = Konsultasi::findOrFail($id);
        $konsultasi->update($validated);

        return redirect()->route('konsultasi.index')
            ->with('success', 'Data konsultasi berhasil diperbarui.');
    }

    // Menghapus data konsultasi
    public function destroy($id)
    {
        $konsultasi = Konsultasi::findOrFail($id);
        $konsultasi->delete();

        return redirect()->route('konsultasi.index')
            ->with('success', 'Data konsultasi berhasil dihapus.');
    }

    // Mencetak laporan data konsultasi dalam bentuk PDF
    public function cetakPdf()
    {
        $konsultasis = Konsultasi::with(['pasien', 'dokter'])
            ->latest()
            ->get();

        $pdf = Pdf::loadView('konsultasi.pdf', compact('konsultasis'))
            ->setPaper('A4', 'landscape');

        return $pdf->download('laporan-data-konsultasi.pdf');
    }
}
