
@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah Data Pasien</h2>

    <form action="{{ route('pasien.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Pasien</label>
            <input
                type="text"
                name="nama"
                id="nama"
                class="form-control"
                value="{{ old('nama') }}"
                placeholder="Masukkan nama pasien"
                required
            >
            @error('nama')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
            <select
                name="jenis_kelamin"
                id="jenis_kelamin"
                class="form-control"
                required
            >
                <option value="">-- Pilih Jenis Kelamin --</option>
                <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>
                    Laki-laki
                </option>
                <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>
                    Perempuan
                </option>
            </select>
            @error('jenis_kelamin')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea
                name="alamat"
                id="alamat"
                class="form-control"
                rows="3"
                placeholder="Masukkan alamat pasien"
                required
            >{{ old('alamat') }}</textarea>
            @error('alamat')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="no_telepon" class="form-label">No Telepon</label>
            <input
                type="text"
                name="no_telepon"
                id="no_telepon"
                class="form-control"
                value="{{ old('no_telepon') }}"
                placeholder="Masukkan nomor telepon"
                required
            >
            @error('no_telepon')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="riwayat_penyakit" class="form-label">Riwayat Penyakit</label>
            <textarea
                name="riwayat_penyakit"
                id="riwayat_penyakit"
                class="form-control"
                rows="4"
                placeholder="Masukkan riwayat penyakit pasien (jika ada)"
            >{{ old('riwayat_penyakit') }}</textarea>
            @error('riwayat_penyakit')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">
            Simpan
        </button>

        <a href="{{ route('pasien.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>
@endsection
