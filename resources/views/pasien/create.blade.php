
@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Tambah Data Pasien</h2>

    <form action="{{ route('pasien.store') }}" method="POST">
        @csrf

        <h5 class="mb-3">A. Identitas Pasien</h5>

        <div class="mb-3">
            <label class="form-label">Nama Pasien</label>
            <input type="text" name="nama" class="form-control"
                value="{{ old('nama') }}" required>
            @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" class="form-control"
                value="{{ old('tanggal_lahir') }}">
            @error('tanggal_lahir') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control" required>
                <option value="">-- Pilih Jenis Kelamin --</option>
                <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
            @error('jenis_kelamin') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="3">{{ old('alamat') }}</textarea>
            @error('alamat') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">No. Telepon</label>
            <input type="text" name="no_telepon" class="form-control"
                value="{{ old('no_telepon') }}" required>
            @error('no_telepon') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <hr>
        <h5 class="mb-3">B. Informasi Perawatan</h5>

        <div class="mb-3">
            <label class="form-label">Tanggal Masuk Pasien</label>
            <input type="date" name="tanggal_masuk" class="form-control"
                value="{{ old('tanggal_masuk') }}" required>
            @error('tanggal_masuk') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Riwayat Penyakit</label>
            <textarea name="riwayat_penyakit" class="form-control" rows="3"
                placeholder="Masukkan riwayat penyakit pasien">{{ old('riwayat_penyakit') }}</textarea>
            @error('riwayat_penyakit') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Asal Rujukan</label>
            <select name="asal_rujukan" class="form-control" required>
                <option value="">-- Pilih Asal Rujukan --</option>
                @foreach (['Puskesmas', 'Klinik', 'Rumah Sakit', 'Mandiri'] as $rujukan)
                    <option value="{{ $rujukan }}" {{ old('asal_rujukan') == $rujukan ? 'selected' : '' }}>
                        {{ $rujukan }}
                    </option>
                @endforeach
            </select>
            @error('asal_rujukan') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Pembayaran</label>
            <select name="jenis_pembayaran" id="jenis_pembayaran"
                class="form-control" required>
                <option value="">-- Pilih Jenis Pembayaran --</option>
                <option value="BPJS" {{ old('jenis_pembayaran') == 'BPJS' ? 'selected' : '' }}>BPJS</option>
                <option value="Umum" {{ old('jenis_pembayaran') == 'Umum' ? 'selected' : '' }}>Umum</option>
            </select>
            @error('jenis_pembayaran') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3" id="kelas_bpjs_group">
            <label class="form-label">Kelas BPJS</label>
            <select name="kelas_bpjs" id="kelas_bpjs" class="form-control">
                <option value="">-- Pilih Kelas BPJS --</option>
                <option value="I" {{ old('kelas_bpjs') == 'I' ? 'selected' : '' }}>Kelas I</option>
                <option value="II" {{ old('kelas_bpjs') == 'II' ? 'selected' : '' }}>Kelas II</option>
                <option value="III" {{ old('kelas_bpjs') == 'III' ? 'selected' : '' }}>Kelas III</option>
            </select>
            @error('kelas_bpjs') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Ruang Perawatan</label>
            <input type="text" name="ruang_perawatan" class="form-control"
                value="{{ old('ruang_perawatan') }}"
                placeholder="Contoh: Ruang Penyakit Dalam, Ruang Anak" required>
            @error('ruang_perawatan') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <hr>

        <button type="submit" class="btn btn-success">
            Simpan Data Pasien
        </button>

        <a href="{{ route('pasien.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>

<script>
    function aturKelasBPJS() {
        const pembayaran = document.getElementById('jenis_pembayaran').value;
        const grup = document.getElementById('kelas_bpjs_group');
        const kelas = document.getElementById('kelas_bpjs');

        if (pembayaran === 'BPJS') {
            grup.style.display = 'block';
            kelas.required = true;
        } else {
            grup.style.display = 'none';
            kelas.required = false;
            kelas.value = '';
        }
    }

    document.getElementById('jenis_pembayaran')
        .addEventListener('change', aturKelasBPJS);

    aturKelasBPJS();
</script>
@endsection
