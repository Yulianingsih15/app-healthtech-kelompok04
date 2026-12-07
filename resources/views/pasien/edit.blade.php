
@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <h2 class="mb-4">Edit Data Pasien</h2>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('pasien.update', $pasien->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Pasien</label>
                    <input type="text" name="nama" class="form-control"
                        value="{{ old('nama', $pasien->nama) }}" required>
                    @error('nama')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control"
                        value="{{ old('tanggal_lahir', $pasien->tanggal_lahir) }}">
                    @error('tanggal_lahir')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-control" required>
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('jenis_kelamin')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $pasien->alamat) }}</textarea>
                    @error('alamat')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="no_telepon" class="form-control"
                        value="{{ old('no_telepon', $pasien->no_telepon) }}" required>
                    @error('no_telepon')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" class="form-control"
                        value="{{ old('tanggal_masuk', $pasien->tanggal_masuk) }}" required>
                    @error('tanggal_masuk')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Riwayat Penyakit</label>
                    <textarea name="riwayat_penyakit" class="form-control" rows="3">{{ old('riwayat_penyakit', $pasien->riwayat_penyakit) }}</textarea>
                    @error('riwayat_penyakit')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Asal Rujukan</label>
                    <select name="asal_rujukan" class="form-control" required>
                        <option value="">-- Pilih Asal Rujukan --</option>
                        @foreach (['Puskesmas', 'Klinik', 'Rumah Sakit', 'Mandiri'] as $rujukan)
                            <option value="{{ $rujukan }}" {{ old('asal_rujukan', $pasien->asal_rujukan) == $rujukan ? 'selected' : '' }}>
                                {{ $rujukan }}
                            </option>
                        @endforeach
                    </select>
                    @error('asal_rujukan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Pembayaran</label>
                    <select name="jenis_pembayaran" id="jenis_pembayaran" class="form-control" required>
                        <option value="">-- Pilih Pembayaran --</option>
                        <option value="BPJS" {{ old('jenis_pembayaran', $pasien->jenis_pembayaran) == 'BPJS' ? 'selected' : '' }}>BPJS</option>
                        <option value="Umum" {{ old('jenis_pembayaran', $pasien->jenis_pembayaran) == 'Umum' ? 'selected' : '' }}>Umum</option>
                    </select>
                    @error('jenis_pembayaran')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3" id="bagian_kelas_bpjs">
                    <label class="form-label">Kelas BPJS</label>
                    <select name="kelas_bpjs" id="kelas_bpjs" class="form-control">
                        <option value="">-- Pilih Kelas BPJS --</option>
                        @foreach (['I', 'II', 'III'] as $kelas)
                            <option value="{{ $kelas }}" {{ old('kelas_bpjs', $pasien->kelas_bpjs) == $kelas ? 'selected' : '' }}>
                                Kelas {{ $kelas }}
                            </option>
                        @endforeach
                    </select>
                    @error('kelas_bpjs')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Ruang Perawatan</label>
                    <input type="text" name="ruang_perawatan" class="form-control"
                        value="{{ old('ruang_perawatan', $pasien->ruang_perawatan) }}" required>
                    @error('ruang_perawatan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('pasien.index') }}" class="btn btn-secondary">Kembali</a>

            </form>
        </div>
    </div>
</div>

<script>
    function aturKelasBPJS() {
        const pembayaran = document.getElementById('jenis_pembayaran').value;
        const bagianKelas = document.getElementById('bagian_kelas_bpjs');
        const kelas = document.getElementById('kelas_bpjs');

        if (pembayaran === 'BPJS') {
            bagianKelas.style.display = 'block';
            kelas.required = true;
        } else {
            bagianKelas.style.display = 'none';
            kelas.required = false;
            kelas.value = '';
        }
    }

    document.getElementById('jenis_pembayaran').addEventListener('change', aturKelasBPJS);
    aturKelasBPJS();
</script>
@endsection
