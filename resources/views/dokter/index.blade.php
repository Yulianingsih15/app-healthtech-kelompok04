@extends('layouts.app')

@section('title', 'Data Dokter')
@section('page-title', 'Data Dokter')

@section('content')

<div class="container-fluid">

    {{-- Header Halaman --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold text-primary mb-1">
                <i class="bi bi-person-badge-fill me-2"></i>
                Data Dokter
            </h4>
            <p class="text-muted mb-0">
                Kelola data dokter dan jadwal praktik.
            </p>
        </div>

        {{-- Tombol Aksi --}}
        <div class="d-flex gap-2">
            <a href="{{ route('dokter.cetakPdf') }}" class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i>
                Cetak PDF
            </a>

            <a href="{{ route('dokter.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                Tambah Dokter
            </a>
        </div>
    </div>

    {{-- Pesan Berhasil --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Pesan Error --}}
    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                Terjadi Kesalahan!
            </strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Kartu Total Dokter --}}
    <div class="row mb-4">
        <div class="col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="bg-primary text-white rounded-3 p-3">
                        <i class="bi bi-people-fill fs-3"></i>
                    </div>

                    <div>
                        <p class="text-muted mb-1">Total Dokter</p>
                        <h3 class="fw-bold mb-0">
                            {{ $dokters->count() }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Data Dokter --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-table text-primary me-2"></i>
                Daftar Dokter
            </h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Dokter</th>
                            <th>Spesialisasi</th>
                            <th>No. Telepon</th>
                            <th>Hari Praktik</th>
                            <th>Jam Praktik</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($dokters as $index => $dokter)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                {{-- Nama dan Email --}}
                                <td>
                                    <div class="fw-semibold">
                                        <i class="bi bi-person-circle text-primary me-1"></i>
                                        {{ $dokter->nama }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $dokter->email ?? '-' }}
                                    </small>
                                </td>

                                {{-- Spesialisasi --}}
                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ $dokter->spesialisasi }}
                                    </span>
                                </td>

                                {{-- Nomor Telepon --}}
                                <td>{{ $dokter->no_hp ?? '-' }}</td>

                                {{-- Hari Praktik --}}
                                <td>
                                    <i class="bi bi-calendar-week text-primary me-1"></i>
                                    {{ $dokter->hari_praktek ?? '-' }}
                                </td>

                                {{-- Jam Praktik --}}
                                <td>
                                    <i class="bi bi-clock text-primary me-1"></i>
                                    {{ $dokter->jam_praktek ?? '-' }}
                                </td>

                                {{-- Tombol Edit dan Hapus --}}
                                <td>
                                    <div class="d-flex justify-content-center gap-2">

                                        {{-- Edit --}}
                                        <a href="{{ route('dokter.edit', $dokter->id) }}"
                                           class="btn btn-warning btn-sm"
                                           title="Edit Data Dokter">
                                            <i class="bi bi-pencil-square"></i>
                                            Edit
                                        </a>

                                        {{-- Hapus --}}
                                        <form action="{{ route('dokter.destroy', $dokter->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Apakah kamu yakin ingin menghapus dokter {{ $dokter->nama }}?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm"
                                                    title="Hapus Data Dokter">
                                                <i class="bi bi-trash"></i>
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-person-x text-secondary fs-1"></i>

                                    <p class="text-muted mt-2 mb-1">
                                        Belum ada data dokter.
                                    </p>

                                    <small class="text-muted">
                                        Silakan klik tombol Tambah Dokter.
                                    </small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Jumlah Data --}}
            <div class="text-muted small mt-3">
                Total {{ $dokters->count() }} data dokter.
            </div>

        </div>
    </div>

</div>

@endsection