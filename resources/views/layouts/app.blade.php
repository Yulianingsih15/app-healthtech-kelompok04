
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'HealthTech') | RS Harapan Medika</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f3f7fc;
            color: #263449;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: linear-gradient(180deg, #123b70, #087cae);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 18px;
            z-index: 100;
        }

        /* BRAND */
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 40px;
            padding: 5px;
        }

        .logo-rs {
            width: 58px;
            height: 58px;
            min-width: 58px;
            display: block;
            flex-shrink: 0;
            background: white;
            border-radius: 14px;
            padding: 4px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .18);
        }

        .brand-text {
            line-height: 1.4;
        }

        .brand-text strong {
            display: block;
            font-size: 14px;
            color: white;
            font-weight: 800;
            letter-spacing: .3px;
        }

        .brand-text small {
            display: block;
            font-size: 10px;
            color: #c8e7f8;
        }

        /* MENU LABEL */
        .menu-label {
            font-size: 11px;
            color: #b8d5ed;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 25px 10px 12px;
        }

        /* MENU SIDEBAR */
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

        .sidebar a i {
            font-size: 18px;
        }

        /* KONTEN UTAMA */
        .main-content {
            margin-left: 250px;
            padding: 28px 35px;
        }

        /* TOPBAR */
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

        /* CONTENT CARD */
        .content-card {
            background: white;
            padding: 28px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(20, 60, 100, .05);
        }

        /* BUTTON */
        .btn-primary {
            background: #087cae;
            border-color: #087cae;
        }

        .btn-primary:hover {
            background: #065f8a;
            border-color: #065f8a;
        }

        /* FORM */
        .form-control,
        .form-select {
            border-radius: 9px;
            padding: 11px 13px;
            border-color: #dce5ef;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #168fc1;
            box-shadow: 0 0 0 .2rem rgba(22, 143, 193, .12);
        }

        /* TABLE */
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

        /* FOOTER */
        footer {
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 20px 10px;
            }

            .brand {
                justify-content: center;
                padding: 0;
            }

            .brand-text {
                display: none;
            }

            .logo-rs {
                width: 45px;
                height: 45px;
                min-width: 45px;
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

            .content-card {
                padding: 18px;
            }

            .topbar {
                padding: 14px;
                flex-wrap: wrap;
                gap: 12px;
            }
        }
    </style>
</head>

<body>

    @php
        $user = auth()->user();
        $role = $user->role;
    @endphp

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <!-- LOGO RS HARAPAN MEDIKA -->
        <div class="brand">

            <svg class="logo-rs"
                 xmlns="http://www.w3.org/2000/svg"
                 viewBox="0 0 100 100"
                 role="img"
                 aria-label="Logo RS Harapan Medika">

                <rect x="2" y="2" width="96" height="96"
                      rx="18" fill="#ffffff"/>

                <path d="M20 86 V36 L50 15 L80 36 V86 Z"
                      fill="#087cae"/>

                <path d="M13 38 L50 10 L87 38"
                      fill="none"
                      stroke="#16b89a"
                      stroke-width="7"
                      stroke-linecap="round"
                      stroke-linejoin="round"/>

                <rect x="43" y="32" width="14" height="30"
                      rx="3" fill="#ffffff"/>

                <rect x="35" y="40" width="30" height="14"
                      rx="3" fill="#ffffff"/>

                <rect x="42" y="66" width="16" height="20"
                      rx="3" fill="#16b89a"/>

                <rect x="25" y="53" width="10" height="10"
                      rx="2" fill="#bcecf0"/>

                <rect x="65" y="53" width="10" height="10"
                      rx="2" fill="#bcecf0"/>

            </svg>

            <div class="brand-text">
                <strong>RS HARAPAN MEDIKA</strong>
                <small>Melayani dengan Sepenuh Hati</small>
            </div>

        </div>

        <!-- MENU UTAMA -->
        <div class="menu-label">Menu Utama</div>

        {{-- DASHBOARD KHUSUS ADMIN --}}
        @if($role === 'admin')

            <a href="{{ route('dashboard') }}">
                <i class="bi bi-grid-fill"></i>
                Dashboard
            </a>

        @endif

        {{-- DATA PASIEN DAN DOKTER: ADMIN & USER 1 --}}
        @if(in_array($role, ['admin', 'user1']))

            <a href="{{ route('pasien.index') }}">
                <i class="bi bi-people-fill"></i>
                Data Pasien
            </a>

            <a href="{{ route('dokter.index') }}">
                <i class="bi bi-person-badge-fill"></i>
                Data Dokter
            </a>

        @endif

        {{-- KONSULTASI DAN RESEP OBAT: ADMIN & USER 2 --}}
        @if(in_array($role, ['admin', 'user2']))

            <a href="{{ route('konsultasi.index') }}">
                <i class="bi bi-calendar2-check-fill"></i>
                Konsultasi
            </a>

            <a href="{{ route('resep-obat.index') }}">
                <i class="bi bi-capsule"></i>
                Resep Obat
            </a>

        @endif

        <!-- MENU LAINNYA: ADMIN -->
        @if($role === 'admin')

            <div class="menu-label">Lainnya</div>

            <a href="{{ url('/') }}">
                <i class="bi bi-house-fill"></i>
                Halaman Utama
            </a>

        @endif

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <div class="topbar">

            <h5>@yield('page-title', 'Sistem Informasi Kesehatan')</h5>

            <div class="d-flex align-items-center gap-3">

                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-person-circle fs-4 text-primary"></i>

                    <div class="lh-sm">
                        <span class="fw-semibold d-block">
                            {{ $user->name }}
                        </span>

                        <small class="text-muted text-uppercase">
                            {{ $role }}
                        </small>
                    </div>
                </div>

                <form action="{{ route('logout') }}"
                      method="POST"
                      class="m-0">

                    @csrf

                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </button>

                </form>

            </div>

        </div>

        <!-- CONTENT -->
        <div class="content-card">
            @yield('content')
        </div>

        <!-- FOOTER -->
        <footer class="text-center mt-4 text-secondary">
            &copy; {{ date('Y') }} RS Harapan Medika.
            Sistem Informasi Pelayanan Kesehatan.
        </footer>

    </main>

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
