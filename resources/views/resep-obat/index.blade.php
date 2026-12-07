
@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-primary mb-1">Data Resep Obat</h2>
            <p class="text-muted mb-0">
                Kelola resep obat pasien HealthTech.
            </p>
        </div>

        <!-- Tombol Cetak PDF dan Tambah Resep Obat -->
        <div class="d-flex gap-2">

            <a href="{{ route('resep-obat.cetakPdf') }}" class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i>
                Cetak PDF
            </a>

            <a href="{{ route('resep-obat.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                Tambah Resep Obat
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

    <!-- Tabel Data Resep Obat -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Pasien</th>
                            <th>Nama Obat</th>
                            <th>Dosis</th>
                            <th>Aturan Pakai</th>
                            <th>Jumlah</th>
                            <th>Catatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($reseps as $index => $resep)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    {{ $resep->konsultasi->pasien->nama ?? 'Konsultasi #' . $resep->konsultasi_id }}
                                </td>

                                <td>{{ $resep->nama_obat }}</td>
                                <td>{{ $resep->dosis }}</td>
                                <td>{{ $resep->aturan_pakai }}</td>
                                <td>{{ $resep->jumlah }}</td>
                                <td>{{ $resep->catatan ?? '-' }}</td>

                                <td>
                                    <a href="{{ route('resep-obat.edit', $resep->id) }}"
                                       class="btn btn-sm btn-warning mb-1">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>

                                    <form action="{{ route('resep-obat.destroy', $resep->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus resep ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger mb-1">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    Belum ada data resep obat.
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
