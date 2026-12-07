<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pasien;
use Barryvdh\DomPDF\Facade\Pdf;

class PasienController extends Controller
{
    // Menampilkan data pasien
    public function index()
    {
        $pasiens = Pasien::all();

        return view('pasien.index', compact('pasiens'));
    }

    // Form tambah pasien
    public function create()
    {
        return view('pasien.create');
    }

    // Menyimpan data pasien
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'required|string|max:20',
            'alamat' => 'nullable|string',
            'no_telepon' => 'required|string|max:20',
            'no_hp' => 'nullable|string|max:20',
            'tanggal_masuk' => 'required|date',
            'riwayat_penyakit' => 'nullable|string',
            'asal_rujukan' => 'required|string|max:255',
            'jenis_pembayaran' => 'required|in:BPJS,Umum',
            'kelas_bpjs' => 'nullable|required_if:jenis_pembayaran,BPJS|in:I,II,III',
            'ruang_perawatan' => 'required|string|max:255',
        ]);

        if ($validated['jenis_pembayaran'] === 'Umum') {
            $validated['kelas_bpjs'] = null;
        }

        Pasien::create($validated);

        return redirect()->route('pasien.index')
            ->with('success', 'Data pasien berhasil ditambahkan.');
    }

    // Form edit pasien
    public function edit($id)
    {
        $pasien = Pasien::findOrFail($id);

        return view('pasien.edit', compact('pasien'));
    }

    // Memperbarui data pasien
    public function update(Request $request, $id)
    {
        $pasien = Pasien::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'required|string|max:20',
            'alamat' => 'nullable|string',
            'no_telepon' => 'required|string|max:20',
            'no_hp' => 'nullable|string|max:20',
            'tanggal_masuk' => 'required|date',
            'riwayat_penyakit' => 'nullable|string',
            'asal_rujukan' => 'required|string|max:255',
            'jenis_pembayaran' => 'required|in:BPJS,Umum',
            'kelas_bpjs' => 'nullable|required_if:jenis_pembayaran,BPJS|in:I,II,III',
            'ruang_perawatan' => 'required|string|max:255',
        ]);

        if ($validated['jenis_pembayaran'] === 'Umum') {
            $validated['kelas_bpjs'] = null;
        }

        $pasien->update($validated);

        return redirect()->route('pasien.index')
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    // Menghapus data pasien
    public function destroy($id)
    {
        $pasien = Pasien::findOrFail($id);
        $pasien->delete();

        return redirect()->route('pasien.index')
            ->with('success', 'Data pasien berhasil dihapus.');
    }

    // Mencetak data pasien ke PDF
    public function cetakPdf()
    {
        $pasiens = Pasien::all();

        $pdf = Pdf::loadView('pasien.pdf', compact('pasiens'))
            ->setPaper('A4', 'landscape');

        return $pdf->download('laporan-data-pasien.pdf');
    }
}
