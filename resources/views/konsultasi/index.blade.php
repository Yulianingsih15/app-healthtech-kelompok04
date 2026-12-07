
@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Data Konsultasi</h2>
            <p class="text-muted mb-0">Kelola data konsultasi pasien dan dokter.</p>
        </div>

        <!-- Tombol Cetak PDF dan Tambah Konsultasi -->
        <div class="d-flex gap-2">

            <a href="{{ route('konsultasi.cetakPdf') }}" class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i> Cetak PDF
            </a>

            <a href="{{ route('konsultasi.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Tambah Konsultasi
            </a>

        </div>
    </div>

    <!-- Pesan Berhasil -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Tabel Data Konsultasi -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Pasien</th>
                            <th>Nama Dokter</th>
                            <th>Tanggal Konsultasi</th>
                            <th>Keluhan</th>
                            <th width="17%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($konsultasis as $index => $konsultasi)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    {{ optional($konsultasi->pasien)->nama ?? 'Pasien tidak ditemukan' }}
                                </td>

                                <td>
                                    {{ optional($konsultasi->dokter)->nama ?? 'Dokter tidak ditemukan' }}
                                </td>

                                <td>
                                    {{ $konsultasi->tanggal_konsultasi }}
                                </td>

                                <td>
                                    {{ $konsultasi->keluhan }}
                                </td>

                                <td>
                                    <a href="{{ route('konsultasi.edit', $konsultasi->id) }}"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>

                                    <form action="{{ route('konsultasi.destroy', $konsultasi->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus konsultasi ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data konsultasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection
