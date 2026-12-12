
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login | RS Harapan Medika</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #123b70, #087cae);
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: white;
            border-radius: 18px;
            padding: 34px 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, .25);
        }

        .logo-rs {
            width: 70px;
            height: 70px;
            display: block;
            margin: 0 auto 12px;
        }

        .login-title {
            text-align: center;
            font-weight: 800;
            color: #123b70;
            margin-bottom: 2px;
        }

        .login-sub {
            text-align: center;
            color: #6b7c93;
            font-size: 14px;
            margin-bottom: 24px;
        }

        .form-control {
            border-radius: 9px;
            padding: 11px 13px;
        }

        .input-group-text {
            border-radius: 9px;
        }

        .btn-login {
            background: #087cae;
            border-color: #087cae;
            color: white;
            padding: 11px;
            border-radius: 9px;
            font-weight: 600;
        }

        .btn-login:hover {
            background: #065f8a;
            border-color: #065f8a;
            color: white;
        }
    </style>
</head>

<body>

<div class="login-card">

    <svg class="logo-rs" xmlns="http://www.w3.org/2000/svg"
         viewBox="0 0 100 100" role="img"
         aria-label="Logo RS Harapan Medika">
        <rect x="2" y="2" width="96" height="96" rx="18" fill="#ffffff"/>
        <path d="M20 86 V36 L50 15 L80 36 V86 Z" fill="#087cae"/>
        <path d="M13 38 L50 10 L87 38" fill="none" stroke="#16b89a"
              stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/>
        <rect x="43" y="32" width="14" height="30" rx="3" fill="#ffffff"/>
        <rect x="35" y="40" width="30" height="14" rx="3" fill="#ffffff"/>
        <rect x="42" y="66" width="16" height="20" rx="3" fill="#16b89a"/>
        <rect x="25" y="53" width="10" height="10" rx="2" fill="#bcecf0"/>
        <rect x="65" y="53" width="10" height="10" rx="2" fill="#bcecf0"/>
    </svg>

    <h4 class="login-title">RS HARAPAN MEDIKA</h4>
    <p class="login-sub">Silakan login untuk melanjutkan</p>

    @if(session('success'))
        <div class="alert alert-success py-2">
            <i class="bi bi-check-circle-fill me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger py-2">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.proses') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi bi-envelope"></i>
                </span>
                <input type="email" name="email" id="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}"
                       placeholder="nama@email.com" required autofocus>
            </div>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Password</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi bi-lock"></i>
                </span>
                <input type="password" name="password" id="password"
                       class="form-control"
                       placeholder="Masukkan password" required>
            </div>
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox"
                   name="remember" id="remember" value="1">
            <label class="form-check-label" for="remember">
                Ingat saya
            </label>
        </div>

        <button type="submit" class="btn btn-login w-100">
            <i class="bi bi-box-arrow-in-right me-1"></i> Login
        </button>
    </form>

    <div class="text-center mt-3">
        <a href="{{ url('/') }}" class="text-decoration-none small">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>

    <p class="text-center text-muted mt-4 mb-0 small">
        &copy; 2026 RS Harapan Medika
    </p>

</div>

</body>
</html>
