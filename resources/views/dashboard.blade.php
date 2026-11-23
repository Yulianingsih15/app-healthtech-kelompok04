@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold text-primary mb-1">Dashboard HealthTech</h2>
        <p class="text-muted mb-0">Ringkasan data aplikasi HealthTech.</p>
    </div>

    <div class="row g-3">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Dokter</p>
                    <h3 class="fw-bold mb-2">{{ $totalDokter }}</h3>
                    <a href="{{ route('dokter.index') }}" class="small">Lihat data</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Pasien</p>
                    <h3 class="fw-bold mb-2">{{ $totalPasien }}</h3>
                    <a href="{{ route('pasien.index') }}" class="small">Lihat data</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Konsultasi</p>
                    <h3 class="fw-bold mb-2">{{ $totalKonsultasi }}</h3>
                    <a href="{{ route('konsultasi.index') }}" class="small">Lihat data</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">Resep Obat</p>
                    <h3 class="fw-bold mb-2">{{ $totalResep }}</h3>
                    <a href="{{ route('resep-obat.index') }}" class="small">Lihat data</a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection