<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('page_title', 'Dashboard') - SMA Negeri 5 Halmahera Timur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-maluku-utara.png') }}">
    <style>
        :root {
            --sman-green: #008744;
            --sman-green-dark: #006633;
            --sman-navy: #0B2545;
            --sman-navy-soft: #133866;
            --sman-gold: #F8B400;
            --sman-red: #D62828;
        }

        body {
            background: linear-gradient(180deg, #eef6f1 0%, #f4f7fb 50%, #f8fafc 100%);
            color: #1e293b;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, var(--sman-navy) 0%, var(--sman-navy-soft) 72%, var(--sman-green-dark) 100%);
            color: #ffffff;
            border-right: 3px solid var(--sman-gold);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            transition: transform 0.25s ease;
        }

        .sidebar-brand {
            padding: 1rem 1.15rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .sidebar-menu {
            padding: 0.75rem 0.75rem 2rem;
            max-height: calc(100vh - 80px);
            overflow-y: auto;
        }

        .sidebar-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--sman-gold);
            padding: 0.85rem 0.75rem 0.35rem;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.85);
            border-radius: 10px;
            padding: 0.55rem 0.8rem;
            margin-bottom: 0.2rem;
            font-size: 0.88rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #ffffff;
        }

        .sidebar .nav-link.active {
            background: linear-gradient(90deg, var(--sman-green) 0%, #109e54 100%);
            color: #ffffff;
            font-weight: 600;
            border-left: 4px solid var(--sman-gold);
        }

        .main-wrapper {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background-color: #ffffff;
            border-bottom: 3px solid var(--sman-green);
            padding: 0.7rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1020;
            box-shadow: 0 4px 14px rgba(11, 37, 69, 0.05);
        }

        .content-area {
            padding: 1.5rem;
            flex-grow: 1;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-wrapper {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    @php $appSetting = \App\Models\Setting::first(); @endphp

    <aside class="sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            @if(!empty($appSetting?->logo))
                <img src="{{ asset('storage/' . $appSetting->logo) }}" alt="Logo Sekolah" width="42" height="42" class="rounded bg-white p-1 flex-shrink-0">
            @elseif(file_exists(public_path('images/logo-maluku-utara.png')))
                <img src="{{ asset('images/logo-maluku-utara.png') }}" alt="Logo Maluku Utara" width="42" height="42" class="rounded bg-white p-1 flex-shrink-0">
            @else
                <div class="rounded d-flex align-items-center justify-content-center fw-bold flex-shrink-0 text-dark" style="width: 42px; height: 42px; background-color: var(--sman-gold);">
                    <i class="bi bi-mortarboard-fill fs-5"></i>
                </div>
            @endif
            <div class="lh-sm">
                <div class="fw-bold" style="font-size: 0.92rem;">SMAN 5 HALTIM</div>
                <small class="fw-semibold d-block" style="color: var(--sman-gold); font-size: 0.68rem;">MARIMOI NGONE FUTURU</small>
            </div>
        </div>

        <div class="sidebar-menu">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>

                <div class="sidebar-label">Data Akademik & SDM</div>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.guru.*') ? 'active' : '' }}" href="{{ Route::has('admin.guru.index') ? route('admin.guru.index') : '#' }}">
                        <i class="bi bi-person-badge"></i> Guru & Tendik
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}" href="{{ Route::has('admin.siswa.index') ? route('admin.siswa.index') : '#' }}">
                        <i class="bi bi-people"></i> Data Siswa
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}" href="{{ Route::has('admin.kelas.index') ? route('admin.kelas.index') : '#' }}">
                        <i class="bi bi-door-open"></i> Data Kelas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.mapel.*') ? 'active' : '' }}" href="{{ Route::has('admin.mapel.index') ? route('admin.mapel.index') : '#' }}">
                        <i class="bi bi-journal-bookmark"></i> Mata Pelajaran
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.tahun-ajaran.*') ? 'active' : '' }}" href="{{ Route::has('admin.tahun-ajaran.index') ? route('admin.tahun-ajaran.index') : '#' }}">
                        <i class="bi bi-calendar-range"></i> Tahun Ajaran
                    </a>
                </li>

                <div class="sidebar-label">Publikasi & Informasi</div>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}" href="{{ Route::has('admin.berita.index') ? route('admin.berita.index') : '#' }}">
                        <i class="bi bi-newspaper"></i> Berita Sekolah
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.pengumuman.*') ? 'active' : '' }}" href="{{ Route::has('admin.pengumuman.index') ? route('admin.pengumuman.index') : '#' }}">
                        <i class="bi bi-megaphone"></i> Pengumuman
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.agenda.*') ? 'active' : '' }}" href="{{ Route::has('admin.agenda.index') ? route('admin.agenda.index') : '#' }}">
                        <i class="bi bi-calendar-event"></i> Agenda Kegiatan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}" href="{{ Route::has('admin.galeri.index') ? route('admin.galeri.index') : '#' }}">
                        <i class="bi bi-images"></i> Galeri Foto & Video
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.fasilitas.*') ? 'active' : '' }}" href="{{ Route::has('admin.fasilitas.index') ? route('admin.fasilitas.index') : '#' }}">
                        <i class="bi bi-building"></i> Fasilitas Sekolah
                    </a>
                </li>

                <div class="sidebar-label">Pengaturan & Akun</div>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.profil.*') ? 'active' : '' }}" href="{{ Route::has('admin.profil.edit') ? route('admin.profil.edit') : '#' }}">
                        <i class="bi bi-bank"></i> Profil & Logo Sekolah
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.multi-role.*') ? 'active' : '' }}" href="{{ Route::has('admin.multi-role.index') ? route('admin.multi-role.index') : '#' }}">
                        <i class="bi bi-person-lines-fill"></i> Akun Guru/Siswa/Ortu
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.akun.*') ? 'active' : '' }}" href="{{ Route::has('admin.akun.edit') ? route('admin.akun.edit') : '#' }}">
                        <i class="bi bi-shield-lock"></i> Akun Administrator
                    </a>
                </li>
            </ul>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="topbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-outline-success d-lg-none" id="sidebarToggle" type="button">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h6 class="mb-0 fw-bold" style="color: var(--sman-navy);">@yield('page_title', 'Dashboard Admin')</h6>
                    <small class="text-muted">SMA Negeri 5 Halmahera Timur</small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 gap-md-3">
                <a href="{{ url('/') }}" target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold">
                    <i class="bi bi-globe me-1"></i> Lihat Website
                </a>

                <div class="dropdown">
                    <button class="btn btn-sm rounded-pill px-3 fw-semibold dropdown-toggle d-flex align-items-center gap-2 text-dark border-0"
                            style="background-color: var(--sman-gold);" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle fs-6"></i>
                        <span class="d-none d-sm-inline">{{ Auth::user()->name ?? 'Admin' }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                        <li>
                            <a class="dropdown-item" href="{{ Route::has('admin.akun.edit') ? route('admin.akun.edit') : '#' }}">
                                <i class="bi bi-gear me-2 text-success"></i> Pengaturan Akun
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item fw-semibold" style="color: var(--sman-red);">
                                    <i class="bi bi-box-arrow-right me-2"></i> Keluar (Logout)
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="content-area">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="py-3 px-4 text-center text-white small" style="background-color: var(--sman-navy);">
            &copy; {{ date('Y') }} SMA Negeri 5 Halmahera Timur • <span style="color: var(--sman-gold);">Marimoi Ngone Futuru</span>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', function () {
            document.getElementById('adminSidebar')?.classList.toggle('show');
        });
    </script>
    @stack('scripts')
</body>
</html>