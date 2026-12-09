@extends('layouts.frontend')

@section('title', 'Beranda - ' . ($setting->nama_website ?? 'SMA Negeri 5 Halmahera Timur'))

@section('content')
    <!-- Hero Section -->
    <section class="py-5 text-white" style="background: linear-gradient(135deg, #0a367a 0%, #0d47a1 55%, #1976d2 100%);">
        <div class="container py-lg-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="badge bg-white text-primary fw-semibold px-3 py-2 rounded-pill mb-3">
                        <i class="bi bi-award-fill me-1"></i> Website Resmi Sekolah • Akreditasi {{ $profil->akreditasi ?? 'B' }}
                    </span>
                    <h1 class="display-5 fw-bold mb-3">
                        Selamat Datang di {{ $profil->nama_sekolah ?? 'SMA Negeri 5 Halmahera Timur' }}
                    </h1>
                    <p class="lead text-white-50 mb-4">
                        {{ $setting->slogan ?? 'Mewujudkan generasi yang beriman, berilmu, berkarakter, dan siap bersaing menghadapi tantangan masa depan.' }}
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ Route::has('profil') ? route('profil') : '#' }}" class="btn btn-light text-primary fw-bold px-4 py-2 rounded-pill">
                            <i class="bi bi-bank me-1"></i> Profil Sekolah
                        </a>
                        <a href="{{ Route::has('berita') ? route('berita') : '#' }}" class="btn btn-outline-light fw-semibold px-4 py-2 rounded-pill">
                            <i class="bi bi-newspaper me-1"></i> Berita Terbaru
                        </a>
                    </div>
                </div>
                <div class="col-lg-5 text-center">
                    <div class="bg-white bg-opacity-10 p-4 rounded-4 border border-white border-opacity-25">
                        @if(!empty($setting->logo))
                            <img src="{{ asset('storage/' . $setting->logo) }}" alt="Logo Sekolah" class="img-fluid mb-3" style="max-height: 170px;">
                        @elseif(file_exists(public_path('images/logo-sekolah.png')))
                            <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo Sekolah" class="img-fluid mb-3" style="max-height: 170px;">
                        @else
                            <i class="bi bi-mortarboard-fill display-1 text-white mb-3 d-block"></i>
                        @endif
                        <h5 class="fw-bold mb-1">{{ $profil->nama_sekolah ?? 'SMA Negeri 5 Halmahera Timur' }}</h5>
                        <p class="small text-white-50 mb-0">NPSN: {{ $profil->npsn ?? '-' }} • Kabupaten Halmahera Timur</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistik Singkat -->
    <section class="container" style="margin-top: -32px;">
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 text-center p-3 card-hover">
                    <div class="text-primary fs-2 mb-1"><i class="bi bi-person-badge"></i></div>
                    <h3 class="fw-bold mb-0">{{ $statistik['guru'] }}</h3>
                    <div class="text-muted small">Tenaga Pendidik (Guru)</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 text-center p-3 card-hover">
                    <div class="text-primary fs-2 mb-1"><i class="bi bi-person-workspace"></i></div>
                    <h3 class="fw-bold mb-0">{{ $statistik['tendik'] }}</h3>
                    <div class="text-muted small">Tenaga Kependidikan</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 text-center p-3 card-hover">
                    <div class="text-primary fs-2 mb-1"><i class="bi bi-people-fill"></i></div>
                    <h3 class="fw-bold mb-0">{{ $statistik['siswa'] }}</h3>
                    <div class="text-muted small">Peserta Didik Aktif</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 text-center p-3 card-hover">
                    <div class="text-primary fs-2 mb-1"><i class="bi bi-door-open-fill"></i></div>
                    <h3 class="fw-bold mb-0">{{ $statistik['kelas'] }}</h3>
                    <div class="text-muted small">Rombongan Belajar</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sambutan Kepala Sekolah -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-md-4 text-center">
                    @if(!empty($profil->foto_kepsek))
                        <img src="{{ asset('storage/' . $profil->foto_kepsek) }}" alt="Kepala Sekolah" class="img-fluid rounded-4 shadow" style="max-height: 320px; object-fit: cover;">
                    @else
                        <div class="bg-blue-soft rounded-4 p-5 text-primary">
                            <i class="bi bi-person-square" style="font-size: 6rem;"></i>
                        </div>
                    @endif
                    <h6 class="fw-bold mt-3 mb-0">{{ $profil->kepala_sekolah ?? 'Kepala Sekolah' }}</h6>
                    <small class="text-muted">Kepala {{ $profil->nama_sekolah ?? 'SMA Negeri 5 Halmahera Timur' }}</small>
                </div>
                <div class="col-md-8">
                    <h3 class="section-title mb-3">Sambutan Kepala Sekolah</h3>
                    <p class="text-secondary lh-lg" style="white-space: pre-line;">
                        {{ $profil->sambutan_kepsek ?? 'Selamat datang di portal resmi SMA Negeri 5 Halmahera Timur.' }}
                    </p>
                    <a href="{{ Route::has('profil') ? route('profil') : '#' }}" class="btn btn-primary rounded-pill px-4 mt-2">
                        Selengkapnya Tentang Sekolah <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Berita Terbaru -->
    <section class="py-5 bg-blue-soft">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h3 class="section-title mb-0">Berita & Kegiatan Terbaru</h3>
                </div>
                <a href="{{ Route::has('berita') ? route('berita') : '#' }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                    Lihat Semua Berita
                </a>
            </div>

            <div class="row g-4">
                @forelse($beritaTerbaru as $berita)
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden card-hover">
                            @if($berita->gambar)
                                <img src="{{ asset('storage/' . $berita->gambar) }}" class="card-img-top" alt="{{ $berita->judul }}" style="height: 200px; object-fit: cover;">
                            @else
                                <div class="bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="bi bi-newspaper fs-1"></i>
                                </div>
                            @endif
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center small text-muted mb-2">
                                    <span class="badge bg-primary bg-opacity-10 text-primary">{{ $berita->kategori }}</span>
                                    <span><i class="bi bi-calendar3 me-1"></i>{{ $berita->created_at->format('d M Y') }}</span>
                                </div>
                                <h6 class="fw-bold text-dark">{{ Str::limit($berita->judul, 60) }}</h6>
                                <p class="text-muted small flex-grow-1">{{ Str::limit(strip_tags($berita->isi), 100) }}</p>
                                <a href="{{ Route::has('berita.detail') ? route('berita.detail', $berita->slug) : '#' }}" class="text-primary fw-semibold small text-decoration-none mt-2">
                                    Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light border text-center py-4 rounded-4">
                            Belum ada berita sekolah yang dipublikasikan.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Pengumuman & Agenda -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <!-- Pengumuman -->
                <div class="col-lg-6">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="section-title mb-0">Pengumuman Resmi</h4>
                        <a href="{{ Route::has('pengumuman') ? route('pengumuman') : '#' }}" class="small text-decoration-none fw-semibold">Semua <i class="bi bi-chevron-right"></i></a>
                    </div>
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="list-group list-group-flush rounded-4">
                            @forelse($pengumumanTerbaru as $info)
                                <a href="{{ Route::has('pengumuman') ? route('pengumuman') : '#' }}" class="list-group-item list-group-item-action p-3">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ $info->judul }}</h6>
                                            <p class="small text-muted mb-0">{{ Str::limit(strip_tags($info->isi), 90) }}</p>
                                        </div>
                                        <span class="badge bg-primary rounded-pill">
                                            {{ \Carbon\Carbon::parse($info->tanggal_publish)->format('d/m/Y') }}
                                        </span>
                                    </div>
                                </a>
                            @empty
                                <div class="p-4 text-center text-muted small">Belum ada pengumuman terbaru.</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Agenda Kegiatan -->
                <div class="col-lg-6">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="section-title mb-0">Agenda Kegiatan</h4>
                        <a href="{{ Route::has('agenda') ? route('agenda') : '#' }}" class="small text-decoration-none fw-semibold">Semua <i class="bi bi-chevron-right"></i></a>
                    </div>
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="list-group list-group-flush rounded-4">
                            @forelse($agendaTerdekat as $agenda)
                                <div class="list-group-item p-3 d-flex align-items-center gap-3">
                                    <div class="bg-blue-primary text-white text-center rounded-3 px-3 py-2" style="min-width: 72px;">
                                        <div class="fw-bold fs-5 lh-1">{{ \Carbon\Carbon::parse($agenda->tanggal_mulai)->format('d') }}</div>
                                        <small style="font-size: 0.72rem;">{{ \Carbon\Carbon::parse($agenda->tanggal_mulai)->format('M Y') }}</small>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-dark mb-1">{{ $agenda->judul }}</h6>
                                        <div class="small text-muted">
                                            <i class="bi bi-clock me-1"></i>{{ $agenda->waktu ?? 'Menyesuaikan' }} &bull;
                                            <i class="bi bi-geo-alt me-1"></i>{{ $agenda->lokasi ?? 'Sekolah' }}
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="p-4 text-center text-muted small">Belum ada agenda kegiatan terjadwal.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection