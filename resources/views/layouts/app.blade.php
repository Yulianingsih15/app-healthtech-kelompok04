
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HealthTech') | HealthTech</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f3f7fc;
            color: #263449;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: linear-gradient(180deg, #123b70, #087cae);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 28px 18px;
        }

        .brand {
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 40px;
            padding-left: 10px;
        }

        .brand i {
            margin-right: 9px;
            color: #75d5ff;
        }

        .menu-label {
            font-size: 11px;
            color: #b8d5ed;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 25px 10px 12px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #e4f1ff;
            text-decoration: none;
            padding: 12px 14px;
            margin-bottom: 7px;
            border-radius: 10px;
            transition: .2s;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,.17);
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 28px 35px;
        }

        .topbar {
            background: white;
            padding: 17px 24px;
            border-radius: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            box-shadow: 0 3px 15px rgba(20, 60, 100, .05);
        }

        .topbar h5 {
            margin: 0;
            font-weight: 700;
            color: #123b70;
        }

        .content-card {
            background: white;
            padding: 28px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(20, 60, 100, .05);
        }

        .btn-primary {
            background: #087cae;
            border-color: #087cae;
        }

        .btn-primary:hover {
            background: #065f8a;
            border-color: #065f8a;
        }

        .form-control, .form-select {
            border-radius: 9px;
            padding: 11px 13px;
            border-color: #dce5ef;
        }

        .form-control:focus, .form-select:focus {
            border-color: #168fc1;
            box-shadow: 0 0 0 .2rem rgba(22, 143, 193, .12);
        }

        .table {
            vertical-align: middle;
        }

        .table thead th {
            background: #edf5fb;
            color: #23496d;
            border-bottom: none;
            padding: 14px;
        }

        .table tbody td {
            padding: 14px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 20px 10px;
            }

            .brand {
                font-size: 0;
                padding-left: 12px;
            }

            .brand i {
                font-size: 25px;
            }

            .sidebar a {
                justify-content: center;
                font-size: 0;
            }

            .sidebar a i {
                font-size: 20px;
            }

            .menu-label {
                display: none;
            }

            .main-content {
                margin-left: 70px;
                padding: 18px 12px;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="brand">
            <i class="bi bi-heart-pulse-fill"></i>
            HealthTech
        </div>

        <div class="menu-label">Menu Utama</div>

        <a href="{{ url('/dashboard') }}">
            <i class="bi bi-grid-fill"></i>
            Dashboard
        </a>

        <a href="{{ route('pasien.index') }}">
            <i class="bi bi-people-fill"></i>
            Data Pasien
        </a>

        <a href="{{ route('dokter.index') }}">
            <i class="bi bi-person-badge-fill"></i>
            Data Dokter
        </a>

        <a href="{{ route('konsultasi.index') }}">
            <i class="bi bi-calendar2-check-fill"></i>
            Konsultasi
        </a>

        <a href="{{ route('resep-obat.index') }}">
            <i class="bi bi-capsule"></i>
            Resep Obat
        </a>

        <div class="menu-label">Lainnya</div>

        <a href="{{ url('/') }}">
            <i class="bi bi-house-fill"></i>
            Halaman Utama
        </a>
    </aside>

    <!-- Main Content -->
    <main class="main-content">

        <div class="topbar">
            <h5>@yield('page-title', 'Sistem Informasi Kesehatan')</h5>

            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-person-circle fs-4 text-primary"></i>
                <span class="fw-semibold">Administrator</span>
            </div>
        </div>

        <div class="content-card">
            @yield('content')
        </div>

        <footer class="text-center mt-4 text-secondary small">
            &copy; {{ date('Y') }} HealthTech. Sistem Informasi Pelayanan Kesehatan.
        </footer>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
