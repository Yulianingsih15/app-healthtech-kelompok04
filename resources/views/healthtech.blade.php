
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RS Harapan Medika - HealthTech</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f0f8f7;
            color: #234;
        }

        header {
            background: linear-gradient(135deg, #087f8c, #075b78);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }

        .brand {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
        }

        .logo {
            width: 75px;
            height: 75px;
            background: white;
            border-radius: 15px;
            padding: 6px;
            flex-shrink: 0;
        }

        .brand-text {
            text-align: left;
        }

        .brand-text h1 {
            margin: 0;
            font-size: 30px;
        }

        .brand-text h2 {
            margin: 5px 0;
            font-size: 19px;
            font-weight: normal;
        }

        .brand-text p {
            margin: 5px 0 0;
            font-size: 13px;
        }

        nav {
            background: white;
            padding: 17px;
            text-align: center;
            box-shadow: 0 2px 8px #00000010;
        }

        nav a {
            display: inline-block;
            margin: 5px 10px;
            color: #087f8c;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover {
            color: #16a085;
        }

        main {
            padding: 40px 20px;
            text-align: center;
        }

        main h2 {
            color: #087f8c;
        }

        .cards {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin-top: 35px;
        }

        .card {
            background: white;
            padding: 25px;
            width: 210px;
            border-radius: 12px;
            box-shadow: 0 3px 10px #00000012;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            color: #087f8c;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #567;
            margin-top: 30px;
        }

        @media (max-width: 600px) {
            .brand-text h1 {
                font-size: 23px;
            }

            .brand-text h2 {
                font-size: 16px;
            }

            .logo {
                width: 60px;
                height: 60px;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="brand">

            <!-- Logo Rumah Sakit -->
            <svg class="logo"
                 xmlns="http://www.w3.org/2000/svg"
                 viewBox="0 0 100 100"
                 role="img"
                 aria-label="Logo RS Harapan Medika">

                <rect width="100" height="100" rx="18" fill="#087f8c"/>

                <path d="M50 15 V85 M15 50 H85"
                      stroke="white"
                      stroke-width="13"
                      stroke-linecap="round"/>

                <path d="M20 85 V42 L50 20 L80 42 V85"
                      fill="none"
                      stroke="#16b89a"
                      stroke-width="5"
                      stroke-linejoin="round"/>
            </svg>

            <div class="brand-text">
                <h1>RS HARAPAN MEDIKA</h1>
                <h2>HealthTech</h2>
                <p>Sistem Informasi Layanan Kesehatan</p>
            </div>

        </div>
    </header>

    <nav>
        <a href="/">Beranda</a>
        <a href="/pasien">Data Pasien</a>
        <a href="/dokter">Data Dokter</a>
        <a href="/konsultasi">Konsultasi</a>
        <a href="/resep-obat">Resep Obat</a>

        @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>
        @else
            <a href="{{ route('login') }}">Login</a>
        @endauth
    </nav>

    <main>
        <h2>Selamat Datang di RS Harapan Medika</h2>

        <p>
            Kelola informasi pasien, dokter, konsultasi,
            dan resep obat dalam satu aplikasi.
        </p>

        <div class="cards">

            <div class="card">
                <h3>Data Pasien</h3>
                <p>Pengelolaan informasi pasien.</p>
            </div>

            <div class="card">
                <h3>Data Dokter</h3>
                <p>Informasi dokter dan spesialisasi.</p>
            </div>

            <div class="card">
                <h3>Konsultasi</h3>
                <p>Informasi jadwal dan keluhan konsultasi.</p>
            </div>

            <div class="card">
                <h3>Resep Obat</h3>
                <p>Informasi resep dan aturan penggunaan obat.</p>
            </div>

        </div>
    </main>

    <footer>
        <p>&copy; 2026 RS Harapan Medika - HealthTech</p>
    </footer>

</body>
</html>
