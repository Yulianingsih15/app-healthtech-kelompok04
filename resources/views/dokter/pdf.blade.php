
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Dokter</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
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
            padding: 8px;
        }

        th {
            background-color: #d9eaf7;
            text-align: center;
        }

        td:first-child {
            text-align: center;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
        }
    </style>
</head>
<body>

    <h2>LAPORAN DATA DOKTER</h2>
    <p>Sistem Informasi HealthTech</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Dokter</th>
                <th>Email</th>
                <th>Spesialisasi</th>
                <th>No. Telepon</th>
                <th>Hari Praktik</th>
                <th>Jam Praktik</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($dokters as $index => $dokter)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $dokter->nama }}</td>
                    <td>{{ $dokter->email ?? '-' }}</td>
                    <td>{{ $dokter->spesialisasi }}</td>
                    <td>{{ $dokter->no_hp ?? '-' }}</td>
                    <td>{{ $dokter->hari_praktek ?? '-' }}</td>
                    <td>{{ $dokter->jam_praktek ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center">
                        Belum ada data dokter.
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
