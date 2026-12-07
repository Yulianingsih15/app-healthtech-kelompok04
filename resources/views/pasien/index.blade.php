
@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Data Pasien</h2>

        <div>
            <a href="{{ route('pasien.cetakPdf') }}" class="btn btn-danger">
                <i class="fas fa-file-pdf"></i> Cetak PDF
            </a>

            <a href="{{ route('pasien.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Pasien
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Pasien</th>
                        <th>Tanggal Lahir</th>
                        <th>Jenis Kelamin</th>
                        <th>No. Telepon</th>
                        <th>Alamat</th>
                        <th>Tanggal Masuk</th>
                        <th>Riwayat Penyakit</th>
                        <th>Asal Rujukan</th>
                        <th>Jenis Pembayaran</th>
                        <th>Kelas BPJS</th>
                        <th>Ruang Perawatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pasiens as $index => $pasien)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $pasien->nama }}</td>
                            <td>{{ $pasien->tanggal_lahir }}</td>
                            <td>{{ $pasien->jenis_kelamin }}</td>
                            <td>{{ $pasien->no_telepon }}</td>
                            <td>{{ $pasien->alamat }}</td>
                            <td>{{ $pasien->tanggal_masuk }}</td>
                            <td>{{ $pasien->riwayat_penyakit }}</td>
                            <td>{{ $pasien->asal_rujukan }}</td>
                            <td>{{ $pasien->jenis_pembayaran }}</td>
                            <td>{{ $pasien->kelas_bpjs }}</td>
                            <td>{{ $pasien->ruang_perawatan }}</td>

                            <td>
                                <a href="{{ route('pasien.edit', $pasien->id) }}"
                                   class="btn btn-sm btn-warning mb-1">
                                    Edit
                                </a>

                                <form action="{{ route('pasien.destroy', $pasien->id) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus data pasien ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="13" class="text-center">
                                Belum ada data pasien.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection
