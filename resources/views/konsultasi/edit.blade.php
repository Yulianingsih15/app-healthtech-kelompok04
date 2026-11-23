
@extends('layouts.app')

@section('title', 'Edit Konsultasi')
@section('page-title', 'Edit Data Konsultasi')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-body p-4">

        <h5 class="mb-4">Form Edit Konsultasi</h5>

        <form action="{{ route('konsultasi.update', $konsultasi->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Pasien</label>
                <select name="pasien_id" class="form-select" required>
                    <option value="">Pilih Pasien</option>
                    @foreach ($pasiens as $pasien)
                        <option value="{{ $pasien->id }}"
                            {{ old('pasien_id', $konsultasi->pasien_id) == $pasien->id ? 'selected' : '' }}>
                            {{ $pasien->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Dokter</label>
                <select name="dokter_id" class="form-select" required>
                    <option value="">Pilih Dokter</option>
                    @foreach ($dokters as $dokter)
                        <option value="{{ $dokter->id }}"
                            {{ old('dokter_id', $konsultasi->dokter_id) == $dokter->id ? 'selected' : '' }}>
                            {{ $dokter->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Konsultasi</label>
                <input type="date"
                    name="tanggal_konsultasi"
                    class="form-control"
                    value="{{ old('tanggal_konsultasi', $konsultasi->tanggal_konsultasi) }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Keluhan</label>
                <textarea name="keluhan" class="form-control" rows="4" required>{{ old('keluhan', $konsultasi->keluhan) }}</textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('konsultasi.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>

        </form>
    </div>
</div>

@endsection
