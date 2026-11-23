
@extends('layouts.app')

@section('title', 'Tambah Dokter')
@section('page-title', 'Tambah Data Dokter')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold text-primary">
        <i class="bi bi-person-plus-fill"></i> Tambah Data Dokter
    </h4>
    <p class="text-muted">Silakan lengkapi informasi dokter dan jadwal praktik.</p>
</div>

<form action="{{ route('dokter.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label fw-semibold">Nama Dokter</label>
        <input type="text" name="nama" class="form-control"
               placeholder="Masukkan nama dokter"
               value="{{ old('nama') }}" required>
        @error('nama')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Spesialisasi</label>
        <input type="text" name="spesialisasi" class="form-control"
               placeholder="Contoh: Dokter Umum"
               value="{{ old('spesialisasi') }}" required>
        @error('spesialisasi')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Nomor Telepon</label>
        <input type="text" name="no_hp" class="form-control"
               placeholder="Masukkan nomor telepon"
               value="{{ old('no_hp') }}">
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control"
               placeholder="Contoh: dokter@email.com"
               value="{{ old('email') }}">
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Hari Praktik</label>
        <input type="text" name="hari_praktek" class="form-control"
               placeholder="Contoh: Senin - Jumat"
               value="{{ old('hari_praktek') }}">
    </div>

    <div class="mb-4">
        <label class="form-label fw-semibold">Jam Praktik</label>
        <input type="text" name="jam_praktek" class="form-control"
               placeholder="Contoh: 08.00 - 12.00 WIB"
               value="{{ old('jam_praktek') }}">
    </div>

    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save"></i> Simpan Data
    </button>

    <a href="{{ route('dokter.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</form>

@endsection
