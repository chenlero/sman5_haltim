<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SMA Negeri 5 Halmahera Timur')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-maluku-utara.png') }}">
</head>
<body class="bg-light">
    <nav class="navbar navbar-light bg-white shadow-sm border-bottom border-success border-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                <img src="{{ asset('images/logo-maluku-utara.png') }}" alt="Logo Maluku Utara" height="44" class="me-2">
                <div>
                    <span class="fw-bold d-block text-success">SMA Negeri 5 Halmahera Timur</span>
                    <small class="text-muted" style="font-size: 11px;">MARIMOI NGONE FUTURU</small>
                </div>
            </a>
        </div>
    </nav>

    <main class="py-4">
        @yield('content')
    </main>

    <footer class="bg-white border-top py-3 mt-5 text-center text-muted small">
        &copy; {{ date('Y') }} SMA Negeri 5 Halmahera Timur • Marimoi Ngone Futuru
    </footer>
</body>
</html>