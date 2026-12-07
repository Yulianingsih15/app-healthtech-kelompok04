
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Resep Obat</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
        }

        h2, p {
            text-align: center;
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #e5e5e5;
            text-align: center;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
        }
    </style>
</head>
<body>

    <h2>LAPORAN DATA RESEP OBAT</h2>
    <p>Sistem Informasi HealthTech</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pasien</th>
                <th>Nama Dokter</th>
                <th>Nama Obat</th>
                <th>Dosis</th>
                <th>Aturan Pakai</th>
                <th>Jumlah</th>
                <th>Catatan</th>
            </tr>
        </thead>

        <tbody>
            @forelse($reseps as $index => $resep)
                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td>
                        {{ $resep->konsultasi->pasien->nama ?? '-' }}
                    </td>

                    <td>
                        {{ $resep->konsultasi->dokter->nama ?? '-' }}
                    </td>

                    <td>{{ $resep->nama_obat }}</td>

                    <td>{{ $resep->dosis }}</td>

                    <td>{{ $resep->aturan_pakai }}</td>

                    <td>{{ $resep->jumlah }}</td>

                    <td>{{ $resep->catatan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">
                        Belum ada data resep obat.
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
