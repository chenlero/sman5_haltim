<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Akun - SMA Negeri 5 Halmahera Timur</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-maluku-utara.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100 p-3">
    <div class="card border-0 shadow-sm rounded-4" style="max-width: 440px; width: 100%;">
        <div class="card-body p-4">
            <div class="text-center mb-3">
                <img src="{{ asset('images/logo-maluku-utara.png') }}" alt="Logo Maluku Utara" height="68" class="mb-2 mx-auto d-block">
                <h5 class="fw-bold mb-1">Registrasi Akun Baru</h5>
                <div class="small text-muted">SMA Negeri 5 Halmahera Timur</div>
                <span class="badge bg-primary bg-opacity-10 text-primary mt-1">Marimoi Ngone Futuru</span>
            </div>

            @if($errors->any())
                <div class="alert alert-danger small">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('register.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Daftar Sebagai</label>
                    <select name="role" class="form-select" required>
                        <option value="siswa">Siswa</option>
                        <option value="orang_tua">Orang Tua / Wali</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kata Sandi</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 rounded-3 fw-semibold">Daftar</button>
                <div class="text-center mt-3 small">
                    Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Login</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
