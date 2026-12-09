<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Siswa - SMA Negeri 5 Halmahera Timur</title>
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
            background: linear-gradient(180deg, #eef6f1 0%, #f4f7fb 45%, #f8fafc 100%);
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-sman {
            background: linear-gradient(90deg, var(--sman-navy) 0%, var(--sman-navy-soft) 65%, var(--sman-green-dark) 100%);
            border-bottom: 4px solid var(--sman-gold);
        }
        .hero-siswa {
            background: linear-gradient(120deg, var(--sman-navy) 0%, #0f3b68 55%, var(--sman-green) 100%);
            color: #ffffff;
            border: 0;
            border-radius: 20px;
            box-shadow: 0 12px 28px rgba(11, 37, 69, 0.16);
        }
        .stat-card {
            border: 0;
            border-radius: 16px;
            color: #ffffff;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
        }
        .stat-tugas { background: linear-gradient(135deg, #008744 0%, #00a854 100%); }
        .stat-nilai { background: linear-gradient(135deg, #0B2545 0%, #1d4ed8 100%); }
        .stat-hadir { background: linear-gradient(135deg, #0284c7 0%, #0ea5e9 100%); }
        .stat-absen { background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%); }
        .portal-card {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(11, 37, 69, 0.06);
            overflow: hidden;
        }
        .card-head-green {
            background: linear-gradient(90deg, var(--sman-green) 0%, #109e54 100%);
            color: #ffffff;
        }
        .card-head-navy {
            background: linear-gradient(90deg, var(--sman-navy) 0%, #174378 100%);
            color: #ffffff;
        }
        .card-head-gold {
            background: linear-gradient(90deg, #d97706 0%, var(--sman-gold) 100%);
            color: #111827;
        }
        .card-head-teal {
            background: linear-gradient(90deg, #0f766e 0%, #0d9488 100%);
            color: #ffffff;
        }
        .tugas-item {
            background-color: #ffffff;
            border: 1px solid #dbe7e0;
            border-left: 5px solid var(--sman-green);
            border-radius: 14px;
        }
        .btn-sman-green {
            background-color: var(--sman-green);
            border-color: var(--sman-green);
            color: #ffffff;
        }
        .btn-sman-green:hover {
            background-color: var(--sman-green-dark);
            border-color: var(--sman-green-dark);
            color: #ffffff;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-sman shadow-sm py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold" href="{{ route('siswa.dashboard') }}">
                <img src="{{ asset('images/logo-maluku-utara.png') }}" alt="Logo Maluku Utara" height="40" class="me-2 rounded bg-white p-1">
                <div>
                    <span class="d-block fs-6">Portal Siswa • SMAN 5 Halmahera Timur</span>
                    <small class="fw-semibold" style="color: var(--sman-gold); font-size: 0.7rem; letter-spacing: 0.05em;">MARIMOI NGONE FUTURU</small>
                </div>
            </a>

            <div class="d-flex align-items-center gap-2 gap-md-3 ms-auto">
                <span class="badge rounded-pill px-3 py-2 text-dark fw-semibold" style="background-color: var(--sman-gold);">
                    <i class="bi bi-person-badge me-1"></i>{{ $siswa->nama ?? $user->name ?? 'Siswa' }}
                </span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm fw-semibold rounded-pill px-3 text-white" style="background-color: var(--sman-red);">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container my-4 flex-grow-1">
        <div class="card hero-siswa mb-4">
            <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="badge rounded-pill px-3 py-1 mb-2 text-dark fw-semibold" style="background-color: var(--sman-gold);">
                        <i class="bi bi-stars me-1"></i>SMA Negeri 5 Halmahera Timur • Marimoi Ngone Futuru
                    </span>
                    <h4 class="fw-bold mb-1">Selamat Datang, {{ $siswa->nama ?? $user->name ?? 'Siswa' }}!</h4>
                    <p class="mb-0 small text-light opacity-90">
                        Kelas: <strong>{{ $siswa->kelas->nama_kelas ?? 'Belum Diatur' }}</strong> • Pantau tugas, konfirmasi pengumpulan, nilai, kehadiran, jadwal, dan materi.
                    </p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="#bagian-tugas" class="btn btn-warning fw-semibold rounded-pill px-3 btn-sm text-dark">
                        <i class="bi bi-send-check me-1"></i>Kumpulkan Tugas
                    </a>
                    <a href="#bagian-kehadiran" class="btn btn-outline-light fw-semibold rounded-pill px-3 btn-sm">
                        <i class="bi bi-calendar-check me-1"></i>Kehadiran
                    </a>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
                <ul class="mb-0 small">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @php
            $absenList = $absensis ?? collect();
            $nilaiList = $nilais ?? collect();
            $jadwalList = $jadwals ?? collect();
            $materiList = $materis ?? collect();
            $tugasItems = $tugasList ?? collect();
            $kumpulMap = $pengumpulanByTugas ?? collect();

            $totalHadir = $absenList->where('status', 'Hadir')->count();
            $totalSakit = $absenList->where('status', 'Sakit')->count();
            $totalIzin  = $absenList->where('status', 'Izin')->count();
            $totalAlpha = $absenList->where('status', 'Alpha')->count();
            $rataNilai  = $nilaiList->count() > 0
                ? round($nilaiList->avg(fn($n) => $n->nilai_akhir ?? $n->nilai ?? $n->skor ?? 0), 1)
                : 0;
        @endphp

        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="card stat-card stat-tugas h-100">
                    <div class="card-body p-3">
                        <div class="small opacity-75">Daftar Tugas</div>
                        <div class="fs-3 fw-bold">{{ $tugasItems->count() }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card stat-card stat-nilai h-100">
                    <div class="card-body p-3">
                        <div class="small opacity-75">Rata-rata Nilai</div>
                        <div class="fs-3 fw-bold">{{ $rataNilai }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card stat-card stat-hadir h-100">
                    <div class="card-body p-3">
                        <div class="small opacity-75">Total Hadir</div>
                        <div class="fs-3 fw-bold">{{ $totalHadir }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card stat-card stat-absen h-100">
                    <div class="card-body p-3">
                        <div class="small opacity-75">Sakit / Izin / Alpha</div>
                        <div class="fs-5 fw-bold">{{ $totalSakit }} / {{ $totalIzin }} / {{ $totalAlpha }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div id="bagian-tugas" class="card portal-card mb-4">
            <div class="card-header card-head-green py-3 px-4 fw-bold d-flex justify-content-between align-items-center">
                <span><i class="bi bi-journal-check me-2"></i>Daftar Tugas & Pengumpulan Siswa</span>
                <span class="badge bg-white text-success rounded-pill">{{ $tugasItems->count() }} Tugas</span>
            </div>
            <div class="card-body p-4" style="background-color: #f7fbf9;">
                @forelse($tugasItems as $tgs)
                    @php $kumpul = $kumpulMap[$tgs->id] ?? null; @endphp
                    <div class="tugas-item p-3 mb-3">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                            <div>
                                <h6 class="fw-bold mb-1" style="color: var(--sman-navy);">{{ $tgs->judul ?? ('Tugas #' . $tgs->id) }}</h6>
                                <p class="text-muted small mb-1">{{ $tgs->instruksi ?? '-' }}</p>
                                <div class="small text-secondary">
                                    <i class="bi bi-calendar-event me-1 text-success"></i>
                                    Batas Waktu: <strong>{{ $tgs->batas_waktu ?? '-' }}</strong>
                                </div>
                            </div>
                            <div>
                                @if($kumpul)
                                    <span class="badge bg-success rounded-pill px-3 py-2">
                                        <i class="bi bi-check-circle-fill me-1"></i>Sudah Dikumpulkan
                                    </span>
                                @else
                                    <span class="badge rounded-pill px-3 py-2 text-dark fw-semibold" style="background-color: var(--sman-gold);">
                                        <i class="bi bi-hourglass-split me-1"></i>Belum Dikumpulkan
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if($kumpul)
                            <div class="alert alert-success py-2 px-3 small mb-3 border-0" style="background-color: #dcfce7; color: #14532d;">
                                <div><strong>Waktu Kumpul:</strong> {{ $kumpul->dikumpulkan_pada ?? '-' }}</div>
                                <div><strong>Catatan:</strong> {{ $kumpul->catatan_jawaban ?? '-' }}</div>
                                @if(!empty($kumpul->link_atau_file))
                                    <div><strong>Lampiran:</strong> {{ $kumpul->link_atau_file }}</div>
                                @endif
                            </div>
                        @endif

                        <form action="{{ route('siswa.tugas.kumpulkan', $tgs->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row g-2 align-items-center">
                                <div class="col-md-6">
                                    <input type="text" name="catatan_jawaban" class="form-control form-control-sm"
                                           value="{{ $kumpul->catatan_jawaban ?? '' }}"
                                           placeholder="Catatan / konfirmasi pengumpulan tugas...">
                                </div>
                                <div class="col-md-6">
                                    <input type="text" name="link_atau_file" class="form-control form-control-sm"
                                           value="{{ $kumpul->link_atau_file ?? '' }}"
                                           placeholder="Link tugas (opsional, mis. Google Drive/Docs)">
                                </div>
                                <div class="col-md-8">
                                    <input type="file" name="file_jawaban" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-sm btn-sman-green w-100 fw-semibold rounded-pill">
                                        <i class="bi bi-send me-1"></i>
                                        {{ $kumpul ? 'Perbarui Pengumpulan' : 'Kumpulkan Tugas' }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                @empty
                    <div class="text-center text-muted py-3">Belum ada tugas untuk kelas Anda.</div>
                @endforelse
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-6">
                <div class="card portal-card h-100">
                    <div class="card-header card-head-navy py-3 px-4 fw-bold">
                        <i class="bi bi-award-fill me-2" style="color: var(--sman-gold);"></i>Rekap Nilai
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Mapel / Jenis</th>
                                        <th class="text-center">Tugas</th>
                                        <th class="text-center">UTS</th>
                                        <th class="text-center">UAS</th>
                                        <th class="pe-3 text-center">Akhir</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($nilaiList as $nl)
                                        <tr>
                                            <td class="ps-3 fw-semibold">{{ $nl->mataPelajaran->nama_mapel ?? ($nl->jenis_nilai ?? 'Penilaian') }}</td>
                                            <td class="text-center">{{ $nl->nilai_tugas ?? '-' }}</td>
                                            <td class="text-center">{{ $nl->nilai_uts ?? '-' }}</td>
                                            <td class="text-center">{{ $nl->nilai_uas ?? '-' }}</td>
                                            <td class="pe-3 text-center">
                                                <span class="badge bg-success rounded-pill px-2">
                                                    {{ $nl->nilai_akhir ?? $nl->nilai ?? $nl->skor ?? '-' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-3">Belum ada data nilai.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div id="bagian-kehadiran" class="col-lg-6">
                <div class="card portal-card h-100">
                    <div class="card-header card-head-teal py-3 px-4 fw-bold">
                        <i class="bi bi-calendar2-check-fill me-2" style="color: var(--sman-gold);"></i>Riwayat Kehadiran
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Tanggal</th>
                                        <th>Status</th>
                                        <th class="pe-3">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($absenList as $abs)
                                        @php
                                            $badgeClass = match($abs->status) {
                                                'Hadir' => 'bg-success',
                                                'Sakit' => 'bg-warning text-dark',
                                                'Izin'  => 'bg-info text-dark',
                                                default => 'bg-danger',
                                            };
                                        @endphp
                                        <tr>
                                            <td class="ps-3 fw-semibold">{{ $abs->tanggal ?? $abs->tgl_absen ?? '-' }}</td>
                                            <td><span class="badge {{ $badgeClass }} rounded-pill px-3">{{ $abs->status ?? '-' }}</span></td>
                                            <td class="pe-3 small text-muted">{{ $abs->keterangan ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-3">Belum ada catatan kehadiran.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card portal-card h-100">
                    <div class="card-header card-head-gold py-3 px-4 fw-bold">
                        <i class="bi bi-clock-fill me-2"></i>Jadwal Pelajaran
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Hari / Jam</th>
                                        <th>Mata Pelajaran</th>
                                        <th class="pe-3">Guru</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($jadwalList as $jdw)
                                        <tr>
                                            <td class="ps-3">
                                                <div class="fw-semibold">{{ $jdw->hari ?? '-' }}</div>
                                                <small class="text-muted">
                                                    {{ $jdw->jam_mulai ?? ($jdw->jam_ke ? 'Jam ke-' . $jdw->jam_ke : '-') }}
                                                    @if(!empty($jdw->jam_selesai)) - {{ $jdw->jam_selesai }} @endif
                                                </small>
                                            </td>
                                            <td>{{ $jdw->mataPelajaran->nama_mapel ?? '-' }}</td>
                                            <td class="pe-3 small text-muted">{{ $jdw->guru->nama ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-3">Belum ada jadwal pelajaran.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card portal-card h-100">
                    <div class="card-header card-head-green py-3 px-4 fw-bold">
                        <i class="bi bi-book-half me-2" style="color: var(--sman-gold);"></i>Materi Pembelajaran
                    </div>
                    <div class="card-body p-3">
                        @forelse($materiList as $mtr)
                            <div class="border rounded-3 p-3 mb-2 bg-light">
                                <div class="fw-bold" style="color: var(--sman-navy);">{{ $mtr->judul ?? 'Materi' }}</div>
                                <div class="small text-muted mb-1">{{ $mtr->deskripsi ?? '-' }}</div>
                                @php $fileMateri = $mtr->file_materi ?? $mtr->link_atau_file ?? null; @endphp
                                @if(!empty($fileMateri))
                                    <a href="{{ str_starts_with($fileMateri, 'http') ? $fileMateri : asset('storage/' . $fileMateri) }}"
                                       target="_blank" class="btn btn-sm btn-sman-green rounded-pill px-3 mt-1">
                                        <i class="bi bi-download me-1"></i>Buka Materi
                                    </a>
                                @endif
                            </div>
                        @empty
                            <div class="text-center text-muted py-3">Belum ada materi pembelajaran.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="py-3 text-center text-white small mt-auto" style="background-color: var(--sman-navy);">
        &copy; {{ date('Y') }} SMA Negeri 5 Halmahera Timur • <span style="color: var(--sman-gold);">Marimoi Ngone Futuru</span>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>