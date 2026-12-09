<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal - SMA Negeri 5 Halmahera Timur</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-maluku-utara.png') }}">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #0d47a1 0%, #1976d2 50%, #42a5f5 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            max-width: 430px;
            width: 100%;
        }
        .login-header {
            background-color: #ffffff;
            padding: 2rem 2rem 1rem;
            text-align: center;
        }
        .btn-primary-custom {
            background-color: #0d47a1;
            border-color: #0d47a1;
            padding: 0.65rem;
            font-weight: 600;
            transition: all 0.2s;
        }
        .btn-primary-custom:hover {
            background-color: #1565c0;
            border-color: #1565c0;
        }
    </style>
</head>
<body class="p-3">

    <div class="card login-card bg-white">
        <div class="login-header">
            @if(file_exists(public_path('images/logo-maluku-utara.png')))
                <img src="{{ asset('images/logo-maluku-utara.png') }}" alt="Logo Maluku Utara" height="78" class="mb-3 mx-auto d-block">
            @elseif(!empty($setting->logo))
                <img src="{{ asset('storage/' . $setting->logo) }}" alt="Logo Sekolah" height="75" class="mb-3 mx-auto d-block">
            @elseif(file_exists(public_path('images/logo-sekolah.png')))
                <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo Sekolah" height="75" class="mb-3 mx-auto d-block">
            @else
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 72px; height: 72px;">
                    <i class="bi bi-mortarboard-fill fs-1"></i>
                </div>
            @endif
            <h5 class="fw-bold text-dark mb-1">Portal</h5>
            <p class="text-muted small mb-1">SMA Negeri 5 Halmahera Timur</p>
            <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold">Marimoi Ngone Futuru</span>
        </div>

        <div class="card-body p-4 pt-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show small" role="alert">
                    <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger small" role="alert">
                    <i class="bi bi-exclamation-triangle me-1"></i> {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label small fw-semibold text-secondary">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-envelope text-primary"></i></span>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="admin@sman5haltim.sch.id" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold text-secondary">Kata Sandi</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-lock text-primary"></i></span>
                        <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                    </div>
                    <a href="{{ url('/') }}" class="small text-decoration-none text-primary">
                        <i class="bi bi-arrow-left"></i> Ke Beranda
                    </a>
                </div>

                <button type="submit" class="btn btn-primary btn-primary-custom w-100 rounded-3">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Dashboard
                </button>
            </form>
<div class="text-center mt-3">
    <div class="small text-muted mb-2">Belum punya akun siswa atau orang tua?</div>
    <a href="{{ route('register') }}" class="btn btn-outline-primary w-100 rounded-3 fw-semibold">
        <i class="bi bi-person-plus me-1"></i>Daftar Akun (Register)
    </a>
</div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
