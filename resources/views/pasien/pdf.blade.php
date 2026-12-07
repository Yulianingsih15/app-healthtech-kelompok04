
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pasien</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        p {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #333;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #d9eaf7;
            text-align: center;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
        }
    </style>
</head>
<body>

    <h2>LAPORAN DATA PASIEN</h2>
    <p>Sistem Informasi HealthTech</p>

    <table>
        <thead>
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
                <th>Pembayaran</th>
                <th>Kelas BPJS</th>
                <th>Ruang Perawatan</th>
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
                </tr>
            @empty
                <tr>
                    <td colspan="12" style="text-align: center;">
                        Belum ada data pasien.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ date('d-m-Y') }}
    </div>

</body>
</html>
