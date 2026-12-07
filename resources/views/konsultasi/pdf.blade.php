
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Konsultasi</title>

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

    <h2>LAPORAN DATA KONSULTASI</h2>
    <p>Sistem Informasi HealthTech</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pasien</th>
                <th>Nama Dokter</th>
                <th>Tanggal Konsultasi</th>
                <th>Keluhan</th>
            </tr>
        </thead>

        <tbody>
            @forelse($konsultasis as $index => $konsultasi)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $konsultasi->pasien->nama ?? '-' }}</td>
                    <td>{{ $konsultasi->dokter->nama ?? '-' }}</td>
                    <td>
                        {{ $konsultasi->tanggal_konsultasi
                            ? \Carbon\Carbon::parse($konsultasi->tanggal_konsultasi)->format('d-m-Y')
                            : '-' }}
                    </td>
                    <td>{{ $konsultasi->keluhan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">
                        Belum ada data konsultasi.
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
