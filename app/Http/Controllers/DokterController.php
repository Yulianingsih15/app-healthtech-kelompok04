<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dokter;
use Barryvdh\DomPDF\Facade\Pdf;

class DokterController extends Controller
{
    // Menampilkan seluruh data dokter
    public function index()
    {
        $dokters = Dokter::all();

        return view('dokter.index', compact('dokters'));
    }

    // Menampilkan form tambah dokter
    public function create()
    {
        return view('dokter.create');
    }

    // Menyimpan data dokter
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'spesialisasi' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:15',
            'email' => 'nullable|email',
            'hari_praktek' => 'nullable|string|max:255',
            'jam_praktek' => 'nullable|string|max:255',
        ]);

        Dokter::create($request->only([
            'nama',
            'spesialisasi',
            'no_hp',
            'email',
            'hari_praktek',
            'jam_praktek',
        ]));

        return redirect()->route('dokter.index')
            ->with('success', 'Data dokter berhasil ditambahkan.');
    }

    // Menampilkan form edit dokter
    public function edit($id)
    {
        $dokter = Dokter::findOrFail($id);

        return view('dokter.edit', compact('dokter'));
    }

    // Memperbarui data dokter
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'spesialisasi' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:15',
            'email' => 'nullable|email',
            'hari_praktek' => 'nullable|string|max:255',
            'jam_praktek' => 'nullable|string|max:255',
        ]);

        $dokter = Dokter::findOrFail($id);

        $dokter->update($request->only([
            'nama',
            'spesialisasi',
            'no_hp',
            'email',
            'hari_praktek',
            'jam_praktek',
        ]));

        return redirect()->route('dokter.index')
            ->with('success', 'Data dokter berhasil diperbarui.');
    }

    // Menghapus data dokter
    public function destroy($id)
    {
        $dokter = Dokter::findOrFail($id);

        $dokter->delete();

        return redirect()->route('dokter.index')
            ->with('success', 'Data dokter berhasil dihapus.');
    }

    // Mencetak laporan data dokter dalam bentuk PDF
    public function cetakPdf()
    {
        $dokters = Dokter::all();

        $pdf = Pdf::loadView('dokter.pdf', compact('dokters'))
            ->setPaper('A4', 'landscape');

        return $pdf->download('laporan-data-dokter.pdf');
    }
}
