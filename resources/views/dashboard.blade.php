
@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <h2 class="fw-bold mb-2">Dashboard HealthTech</h2>
    <p class="text-muted">Ringkasan data aplikasi HealthTech.</p>

    <!-- Kartu Statistik -->
    <div class="row mt-4">

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Dokter</h6>
                    <h2 class="fw-bold text-primary">{{ $totalDokter }}</h2>
                    <a href="{{ url('/dokter') }}">Lihat data</a>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Pasien</h6>
                    <h2 class="fw-bold text-success">{{ $totalPasien }}</h2>
                    <a href="{{ url('/pasien') }}">Lihat data</a>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Konsultasi</h6>
                    <h2 class="fw-bold text-warning">{{ $totalKonsultasi }}</h2>
                    <a href="{{ url('/konsultasi') }}">Lihat data</a>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Resep Obat</h6>
                    <h2 class="fw-bold text-danger">{{ $totalResep }}</h2>
                    <a href="{{ url('/resep-obat') }}">Lihat data</a>
                </div>
            </div>
        </div>

    </div>

    <!-- Grafik -->
    <div class="row mt-4">

        <div class="col-md-8 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold">Grafik Statistik HealthTech</h5>
                </div>

                <div class="card-body">
                    <canvas id="grafikBatang" height="120"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold">Persentase Data</h5>
                </div>

                <div class="card-body">
                    <canvas id="grafikLingkaran"></canvas>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const labels = [
        'Dokter',
        'Pasien',
        'Konsultasi',
        'Resep Obat'
    ];

    const jumlahData = [
        {{ $totalDokter }},
        {{ $totalPasien }},
        {{ $totalKonsultasi }},
        {{ $totalResep }}
    ];

    // Grafik Batang
    new Chart(document.getElementById('grafikBatang'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Data',
                data: jumlahData,
                backgroundColor: [
                    '#0d6efd',
                    '#198754',
                    '#ffc107',
                    '#dc3545'
                ],
                borderRadius: 8,
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    // Grafik Lingkaran
    new Chart(document.getElementById('grafikLingkaran'), {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: jumlahData,
                backgroundColor: [
                    '#0d6efd',
                    '#198754',
                    '#ffc107',
                    '#dc3545'
                ],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>

@endsection
