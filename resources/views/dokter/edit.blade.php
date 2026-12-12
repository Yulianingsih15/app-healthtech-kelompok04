@extends('layouts.app')

@section('title', 'Edit Dokter')
@section('page-title', 'Edit Data Dokter')

@section('content')

<div class="container-fluid">

    {{-- Header Halaman --}}
    <div class="mb-4">
        <h4 class="fw-bold text-primary mb-1">
            <i class="bi bi-pencil-square me-2"></i>
            Edit Data Dokter
        </h4>
        <p class="text-muted mb-0">
            Perbarui informasi dokter dan jadwal praktik RS Harapan Medika.
        </p>
    </div>

    {{-- Notifikasi Error --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                Terjadi Kesalahan!
            </strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Form Edit Dokter --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-bold mb-1">
                <i class="bi bi-person-badge text-primary me-2"></i>
                Informasi Dokter
            </h5>
            <p class="text-muted small mb-0">
                Silakan periksa dan perbarui data dokter berikut.
            </p>
        </div>

        <div class="card-body p-4">

            <form action="{{ route('dokter.update', $dokter->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row">

                    {{-- Nama Dokter --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Nama Dokter <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="nama"
                               class="form-control @error('nama') is-invalid @enderror"
                               placeholder="Masukkan nama dokter"
                               value="{{ old('nama', $dokter->nama) }}"
                               required>

                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Spesialisasi --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Spesialisasi <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="spesialisasi"
                               class="form-control @error('spesialisasi') is-invalid @enderror"
                               placeholder="Contoh: Penyakit Dalam"
                               value="{{ old('spesialisasi', $dokter->spesialisasi) }}"
                               required>

                        @error('spesialisasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Nomor Telepon --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Nomor Telepon
                        </label>

                        <input type="text"
                               name="no_hp"
                               class="form-control @error('no_hp') is-invalid @enderror"
                               placeholder="Contoh: 081234567890"
                               value="{{ old('no_hp', $dokter->no_hp) }}">

                        @error('no_hp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Email
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="Contoh: dokter@gmail.com"
                               value="{{ old('email', $dokter->email) }}">

                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Hari Praktik --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Hari Praktik
                        </label>

                        <input type="text"
                               name="hari_praktek"
                               class="form-control @error('hari_praktek') is-invalid @enderror"
                               placeholder="Contoh: Senin - Jumat"
                               value="{{ old('hari_praktek', $dokter->hari_praktek) }}">

                        @error('hari_praktek')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Jam Praktik --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Jam Praktik
                        </label>

                        <input type="text"
                               name="jam_praktek"
                               class="form-control @error('jam_praktek') is-invalid @enderror"
                               placeholder="Contoh: 08.00 - 12.00 WIB"
                               value="{{ old('jam_praktek', $dokter->jam_praktek) }}">

                        @error('jam_praktek')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- Tombol --}}
                <div class="d-flex justify-content-end gap-2 mt-4">

                    <a href="{{ route('dokter.index') }}"
                       class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i>
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection