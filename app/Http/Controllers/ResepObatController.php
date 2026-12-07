<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ResepObat;
use App\Models\Konsultasi;
use Barryvdh\DomPDF\Facade\Pdf;

class ResepObatController extends Controller
{
    // Menampilkan daftar resep obat
    public function index()
    {
        $reseps = ResepObat::with(['konsultasi.pasien'])->get();

        return view('resep-obat.index', compact('reseps'));
    }

    // Menampilkan form tambah resep
    public function create()
    {
        $konsultasis = Konsultasi::with(['pasien', 'dokter'])->get();

        return view('resep-obat.create', compact('konsultasis'));
    }

    // Menyimpan resep obat
    public function store(Request $request)
    {
        $validated = $request->validate([
            'konsultasi_id' => 'required|exists:konsultasi,id',
            'nama_obat' => 'required|string|max:255',
            'dosis' => 'required|string|max:255',
            'aturan_pakai' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'catatan' => 'nullable|string',
        ]);

        ResepObat::create($validated);

        return redirect()->route('resep-obat.index')
            ->with('success', 'Data resep obat berhasil ditambahkan.');
    }

    // Menampilkan form edit resep
    public function edit($id)
    {
        $resep = ResepObat::findOrFail($id);

        $konsultasis = Konsultasi::with(['pasien', 'dokter'])->get();

        return view('resep-obat.edit', compact('resep', 'konsultasis'));
    }

    // Memperbarui data resep
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'konsultasi_id' => 'required|exists:konsultasi,id',
            'nama_obat' => 'required|string|max:255',
            'dosis' => 'required|string|max:255',
            'aturan_pakai' => 'required|string|max:255',
            'jumlah' => 'required|integer|min:1',
            'catatan' => 'nullable|string',
        ]);

        $resep = ResepObat::findOrFail($id);
        $resep->update($validated);

        return redirect()->route('resep-obat.index')
            ->with('success', 'Data resep obat berhasil diperbarui.');
    }

    // Menghapus resep obat
    public function destroy($id)
    {
        $resep = ResepObat::findOrFail($id);

        $resep->delete();

        return redirect()->route('resep-obat.index')
            ->with('success', 'Data resep obat berhasil dihapus.');
    }

    // Mencetak laporan resep obat dalam bentuk PDF
    public function cetakPdf()
    {
        $reseps = ResepObat::with(['konsultasi.pasien', 'konsultasi.dokter'])
            ->latest()
            ->get();

        $pdf = Pdf::loadView('resep-obat.pdf', compact('reseps'))
            ->setPaper('A4', 'landscape');

        return $pdf->download('laporan-data-resep-obat.pdf');
    }
}
