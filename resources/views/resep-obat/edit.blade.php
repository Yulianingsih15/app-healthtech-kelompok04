
@extends('layouts.app')

@section('title', 'Edit Resep Obat')
@section('page-title', 'Edit Resep Obat')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold text-primary">
            <i class="bi bi-pencil-square"></i> Edit Resep Obat
        </h4>
        <p class="text-muted">Perbarui informasi resep obat pasien.</p>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Form Edit Resep Obat</h5>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Periksa kembali data yang dimasukkan:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('resep-obat.update', $resep->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Pasien dan Konsultasi
                    </label>

                    <select name="konsultasi_id" class="form-select" required>
                        <option value="">-- Pilih Pasien --</option>

                        @foreach ($konsultasis as $konsultasi)
                            <option
                                value="{{ $konsultasi->id }}"
                                {{ old('konsultasi_id', $resep->konsultasi_id) == $konsultasi->id ? 'selected' : '' }}>

                                {{ $konsultasi->pasien->nama ?? 'Pasien tidak ditemukan' }}
                                -
                                {{ $konsultasi->dokter->nama ?? 'Dokter tidak ditemukan' }}

                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Obat</label>
                    <input type="text"
                           name="nama_obat"
                           class="form-control"
                           value="{{ old('nama_obat', $resep->nama_obat) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Dosis</label>
                    <input type="text"
                           name="dosis"
                           class="form-control"
                           value="{{ old('dosis', $resep->dosis) }}"
                           placeholder="Contoh: 500 mg"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Aturan Pakai</label>
                    <input type="text"
                           name="aturan_pakai"
                           class="form-control"
                           value="{{ old('aturan_pakai', $resep->aturan_pakai) }}"
                           placeholder="Contoh: 2 kali sehari"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Jumlah</label>
                    <input type="number"
                           name="jumlah"
                           class="form-control"
                           value="{{ old('jumlah', $resep->jumlah) }}"
                           min="1"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Catatan</label>
                    <textarea name="catatan"
                              class="form-control"
                              rows="3">{{ old('catatan', $resep->catatan) }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('resep-obat.index') }}"
                       class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

@endsection