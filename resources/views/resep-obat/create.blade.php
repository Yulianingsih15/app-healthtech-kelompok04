
@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- Judul Halaman --}}
    <div class="mb-4">
        <h2 class="fw-bold text-primary">Tambah Resep Obat</h2>
        <p class="text-muted">Masukkan informasi resep obat pasien.</p>
    </div>

    {{-- Form Tambah Resep --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('resep-obat.store') }}" method="POST">
                @csrf

                {{-- Pilih Konsultasi --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Pilih Konsultasi</label>

                    <select name="konsultasi_id" class="form-select" required>
                        <option value="">-- Pilih Konsultasi --</option>

                        @foreach($konsultasis as $konsultasi)
                            <option value="{{ $konsultasi->id }}"
                                {{ old('konsultasi_id') == $konsultasi->id ? 'selected' : '' }}>

                                ID: {{ $konsultasi->id }}
                                - Pasien: {{ $konsultasi->pasien->nama ?? 'Tidak tersedia' }}
                                - Keluhan: {{ $konsultasi->keluhan }}

                            </option>
                        @endforeach
                    </select>

                    @error('konsultasi_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Nama Obat --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Obat</label>

                    <input
                        type="text"
                        name="nama_obat"
                        class="form-control"
                        value="{{ old('nama_obat') }}"
                        placeholder="Contoh: Paracetamol"
                        required
                    >

                    @error('nama_obat')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Dosis --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Dosis</label>

                    <input
                        type="text"
                        name="dosis"
                        class="form-control"
                        value="{{ old('dosis') }}"
                        placeholder="Contoh: 500 mg"
                        required
                    >

                    @error('dosis')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Aturan Pakai --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Aturan Pakai</label>

                    <input
                        type="text"
                        name="aturan_pakai"
                        class="form-control"
                        value="{{ old('aturan_pakai') }}"
                        placeholder="Contoh: 3 kali sehari"
                        required
                    >

                    @error('aturan_pakai')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Jumlah Obat --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Jumlah Obat</label>

                    <input
                        type="number"
                        name="jumlah"
                        class="form-control"
                        value="{{ old('jumlah') }}"
                        min="1"
                        placeholder="Masukkan jumlah obat"
                        required
                    >

                    @error('jumlah')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Catatan --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Catatan</label>

                    <textarea
                        name="catatan"
                        class="form-control"
                        rows="3"
                        placeholder="Catatan tambahan (opsional)"
                    >{{ old('catatan') }}</textarea>

                    @error('catatan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Resep
                    </button>

                    <a href="{{ route('resep-obat.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection
