<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beranda') - SMA Negeri 5 Halmahera Timur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @php $appSetting = \App\Models\Setting::first(); @endphp
    @if(!empty($appSetting->favicon))
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $appSetting->favicon) }}">
    @endif
    <style>
        :root {
            --primary-blue: #0d47a1;
            --secondary-blue: #1976d2;
        }
        body {
            background-color: #f8fafc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .topbar-info {
            background-color: #0b3b82;
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.82rem;
            padding: 0.4rem 0;
        }
        .navbar-brand-title {
            color: var(--primary-blue);
            font-weight: 700;
            line-height: 1.2;
        }
        .nav-link.active {
            color: var(--primary-blue) !important;
            font-weight: 600;
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Topbar Info & Tombol Login -->
    <div class="topbar-info">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <span><i class="bi bi-geo-alt-fill me-1"></i> {{ $appSetting->alamat ?? 'Kabupaten Halmahera Timur, Provinsi Maluku Utara' }}</span>
                <span><i class="bi bi-envelope-fill me-1"></i> {{ $appSetting->email ?? 'info@sman5haltim.sch.id' }}</span>
            </div>

            <div class="d-flex align-items-center gap-2">
                @auth
                    @php
                        $dashboardUrl = match(auth()->user()->role) {
                            'admin'     => route('admin.dashboard'),
                            'guru'      => route('guru.dashboard'),
                            'siswa'     => route('siswa.dashboard'),
                            'orang_tua' => route('ortu.dashboard'),
                            default     => route('home'),
                        };
                    @endphp
                    <a href="{{ $dashboardUrl }}" class="btn btn-sm btn-light text-primary fw-semibold rounded-pill px-3 py-0">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3 py-0">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-light text-primary fw-semibold rounded-pill px-3 py-0">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Navbar Utama -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                @if(!empty($appSetting->logo))
                    <img src="{{ asset('storage/' . $appSetting->logo) }}" alt="Logo" width="42" height="42" class="rounded">
                @elseif(file_exists(public_path('images/logo-sekolah.png')))
                    <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo" width="42" height="42" class="rounded">
                @else
                    <div class="bg-primary text-white rounded d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                        <i class="bi bi-mortarboard-fill fs-5"></i>
                    </div>
                @endif
                <div>
                    <div class="navbar-brand-title">{{ $appSetting->nama_sekolah ?? 'SMA Negeri 5 Halmahera Timur' }}</div>
                    <small class="text-muted" style="font-size: 0.75rem;">{{ $appSetting->slogan ?? 'Unggul dalam Prestasi, Luhur dalam Budi Pekerti' }}</small>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('profil') ? 'active' : '' }}" href="{{ route('profil') }}">Profil</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('guru', 'siswa', 'akademik') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown">
                            Akademik & Warga
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('guru') }}">Guru & Tendik</a></li>
                            <li><a class="dropdown-item" href="{{ route('siswa') }}">Data Siswa</a></li>
                            <li><a class="dropdown-item" href="{{ route('akademik') }}">Informasi Akademik</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('berita*', 'pengumuman', 'agenda', 'fasilitas') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown">
                            Informasi
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('berita') }}">Berita Sekolah</a></li>
                            <li><a class="dropdown-item" href="{{ route('pengumuman') }}">Pengumuman</a></li>
                            <li><a class="dropdown-item" href="{{ route('agenda') }}">Agenda Kegiatan</a></li>
                            <li><a class="dropdown-item" href="{{ route('fasilitas') }}">Fasilitas Sekolah</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('galeri') ? 'active' : '' }}" href="{{ route('galeri') }}">Galeri</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">Kontak</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="min-vh-100">
        @if(session('success'))
            <div class="container mt-3">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center small">
            <p class="mb-0">{{ $appSetting->footer_text ?? '© ' . date('Y') . ' SMA Negeri 5 Halmahera Timur. Hak Cipta Dilindungi.' }}</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>