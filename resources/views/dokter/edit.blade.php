
@extends('layouts.app')

@section('title', 'Edit Dokter')
@section('page-title', 'Edit Data Dokter')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold text-primary">
        <i class="bi bi-pencil-square"></i> Edit Data Dokter
    </h4>
    <p class="text-muted">Perbarui informasi dan jadwal praktik dokter.</p>
</div>

<form action="{{ route('dokter.update', $dokter->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label fw-semibold">Nama Dokter</label>
        <input type="text" name="nama" class="form-control"
               value="{{ old('nama', $dokter->nama) }}" required>
        @error('nama')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Spesialisasi</label>
        <input type="text" name="spesialisasi" class="form-control"
               value="{{ old('spesialisasi', $dokter->spesialisasi) }}" required>
        @error('spesialisasi')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Nomor Telepon</label>
        <input type="text" name="no_hp" class="form-control"
               value="{{ old('no_hp', $dokter->no_hp) }}">
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control"
               value="{{ old('email', $dokter->email) }}">
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Hari Praktik</label>
        <input type="text" name="hari_praktek" class="form-control"
               placeholder="Contoh: Senin - Jumat"
               value="{{ old('hari_praktek', $dokter->hari_praktek) }}">
    </div>

    <div class="mb-4">
        <label class="form-label fw-semibold">Jam Praktik</label>
        <input type="text" name="jam_praktek" class="form-control"
               placeholder="Contoh: 08.00 - 12.00 WIB"
               value="{{ old('jam_praktek', $dokter->jam_praktek) }}">
    </div>

    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save"></i> Simpan Perubahan
    </button>

    <a href="{{ route('dokter.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</form>

@endsection
