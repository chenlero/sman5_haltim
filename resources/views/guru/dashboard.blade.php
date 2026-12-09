<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Guru - SMA Negeri 5 Halmahera Timur</title>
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
        .hero-guru {
            background: linear-gradient(120deg, var(--sman-green-dark) 0%, var(--sman-green) 50%, var(--sman-navy) 100%);
            color: #ffffff;
            border: 0;
            border-radius: 20px;
            box-shadow: 0 12px 28px rgba(0, 102, 51, 0.16);
        }
        .portal-card {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(11, 37, 69, 0.06);
            overflow: hidden;
        }
        .head-green {
            background: linear-gradient(90deg, var(--sman-green) 0%, #109e54 100%);
            color: #ffffff;
        }
        .head-navy {
            background: linear-gradient(90deg, var(--sman-navy) 0%, #174378 100%);
            color: #ffffff;
        }
        .head-gold {
            background: linear-gradient(90deg, #d97706 0%, var(--sman-gold) 100%);
            color: #111827;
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
        .table thead th {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--sman-navy);
            background-color: #eef4fa;
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-sman shadow-sm py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold" href="{{ route('guru.dashboard') }}">
                <img src="{{ asset('images/logo-maluku-utara.png') }}" alt="Logo Maluku Utara" height="40" class="me-2 rounded bg-white p-1">
                <div>
                    <span class="d-block fs-6">Portal Guru • SMAN 5 Halmahera Timur</span>
                    <small class="fw-semibold" style="color: var(--sman-gold); font-size: 0.7rem; letter-spacing: 0.05em;">MARIMOI NGONE FUTURU</small>
                </div>
            </a>

            <div class="d-flex align-items-center gap-2 gap-md-3 ms-auto">
                <span class="badge rounded-pill px-3 py-2 text-dark fw-semibold" style="background-color: var(--sman-gold);">
                    <i class="bi bi-person-circle me-1"></i>{{ $guru->nama ?? $user->name }}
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
        <div class="card hero-guru mb-4">
            <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="badge rounded-pill px-3 py-1 mb-2 text-dark fw-semibold" style="background-color: var(--sman-gold);">
                        <i class="bi bi-mortarboard-fill me-1"></i>SMA Negeri 5 Halmahera Timur • Marimoi Ngone Futuru
                    </span>
                    <h4 class="fw-bold mb-1">Selamat datang, {{ $user->name ?? ($guru->nama ?? 'Guru') }}!</h4>
                    <p class="mb-0 small text-light opacity-90">
                        Guru aktif: <strong>{{ $guru->nama ?? $user->name }}</strong> • Kelola tugas, pengumpulan siswa, nilai, dan absensi harian.
                    </p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <span class="badge bg-white text-dark px-3 py-2 rounded-pill fw-semibold">
                        <i class="bi bi-list-task text-success me-1"></i>Tugas: {{ ($tugasList ?? collect())->count() }}
                    </span>
                    <span class="badge text-dark px-3 py-2 rounded-pill fw-semibold" style="background-color: var(--sman-gold);">
                        <i class="bi bi-inbox me-1"></i>Terkumpul: {{ ($pengumpulanTugas ?? collect())->count() }}
                    </span>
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
            $daftarSiswa = $siswaAktif ?? ($siswaList ?? collect());
            $daftarMapel = $mapelList ?? collect();
            $daftarKelas = $kelasList ?? collect();
            $daftarTugas = $tugasList ?? collect();
            $daftarNilai = $nilais ?? collect();
            $daftarPengumpulan = $pengumpulanTugas ?? collect();
            $mapJudulTugas = $tugasJudulMap ?? collect();
            $mapNamaSiswa = $siswaNamaMap ?? collect();
            $mapNamaUser = $userNamaMap ?? collect();
        @endphp

        <div class="row g-4">
            {{-- Form Tambah Tugas Siswa --}}
            <div class="col-lg-6">
                <div class="card portal-card h-100">
                    <div class="card-header head-green py-3 px-4 fw-bold">
                        <i class="bi bi-journal-plus me-2" style="color: var(--sman-gold);"></i>Tambah Tugas Siswa
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('guru.tugas.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Judul Tugas</label>
                                <input type="text" name="judul" class="form-control" placeholder="Contoh: Latihan Soal Bab 2" required>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label class="form-label small fw-semibold">Kelas</label>
                                    <select name="kelas_id" class="form-select">
                                        <option value="">-- Pilih Kelas --</option>
                                        @foreach($daftarKelas as $k)
                                            <option value="{{ $k->id }}">{{ $k->nama_kelas ?? $k->nama ?? ('Kelas #' . $k->id) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-semibold">Mata Pelajaran</label>
                                    <select name="mata_pelajaran_id" class="form-select">
                                        <option value="">-- Pilih Mapel --</option>
                                        @foreach($daftarMapel as $m)
                                            <option value="{{ $m->id }}">{{ $m->nama_mapel ?? $m->nama ?? ('Mapel #' . $m->id) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Batas Waktu</label>
                                <input type="date" name="batas_waktu" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Instruksi Tugas</label>
                                <textarea name="instruksi" rows="3" class="form-control" placeholder="Tuliskan instruksi atau catatan pengumpulan tugas"></textarea>
                            </div>

                            <button type="submit" class="btn btn-sman-green w-100 rounded-pill fw-semibold py-2">
                                <i class="bi bi-send me-1"></i>Simpan Tugas
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Input / Perbarui Nilai Siswa --}}
            <div class="col-lg-6">
                <div class="card portal-card h-100">
                    <div class="card-header head-navy py-3 px-4 fw-bold">
                        <i class="bi bi-journal-check me-2" style="color: var(--sman-gold);"></i>Input / Perbarui Nilai Siswa
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('guru.nilai.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Siswa</label>
                                <select name="siswa_id" class="form-select" required>
                                    <option value="">-- Pilih Siswa --</option>
                                    @foreach($daftarSiswa as $s)
                                        <option value="{{ $s->id }}">
                                            {{ $s->nama ?? $s->nama_siswa ?? ('Siswa #' . $s->id) }}
                                            ({{ $s->kelas->nama_kelas ?? 'Tanpa Kelas' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Mata Pelajaran</label>
                                <select name="mata_pelajaran_id" class="form-select" required>
                                    <option value="">-- Pilih Mapel --</option>
                                    @foreach($daftarMapel as $m)
                                        <option value="{{ $m->id }}">{{ $m->nama_mapel ?? $m->nama ?? ('Mapel #' . $m->id) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-4">
                                    <label class="form-label small fw-semibold">Tugas (30%)</label>
                                    <input type="number" step="0.01" name="nilai_tugas" class="form-control" min="0" max="100" required>
                                </div>
                                <div class="col-4">
                                    <label class="form-label small fw-semibold">UTS (30%)</label>
                                    <input type="number" step="0.01" name="nilai_uts" class="form-control" min="0" max="100" required>
                                </div>
                                <div class="col-4">
                                    <label class="form-label small fw-semibold">UAS (40%)</label>
                                    <input type="number" step="0.01" name="nilai_uas" class="form-control" min="0" max="100" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Catatan Guru (Opsional)</label>
                                <input type="text" name="catatan_guru" class="form-control" placeholder="Contoh: Sangat aktif di kelas">
                            </div>

                            <button type="submit" class="btn btn-sman-green w-100 rounded-pill fw-semibold py-2">
                                <i class="bi bi-save me-1"></i>Simpan Nilai
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Catat Absensi Harian Siswa --}}
            <div class="col-lg-6">
                <div class="card portal-card h-100">
                    <div class="card-header head-gold py-3 px-4 fw-bold">
                        <i class="bi bi-calendar-check-fill me-2"></i>Catat Absensi Harian Siswa
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('guru.absensi.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Siswa</label>
                                <select name="siswa_id" class="form-select" required>
                                    <option value="">-- Pilih Siswa --</option>
                                    @foreach($daftarSiswa as $s)
                                        <option value="{{ $s->id }}">{{ $s->nama ?? $s->nama_siswa ?? ('Siswa #' . $s->id) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label class="form-label small fw-semibold">Kelas</label>
                                    <select name="kelas_id" class="form-select" required>
                                        <option value="">-- Pilih Kelas --</option>
                                        @foreach($daftarKelas as $k)
                                            <option value="{{ $k->id }}">{{ $k->nama_kelas ?? $k->nama ?? ('Kelas #' . $k->id) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-semibold">Tanggal</label>
                                    <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-5">
                                    <label class="form-label small fw-semibold">Status</label>
                                    <select name="status" class="form-select" required>
                                        <option value="Hadir">Hadir</option>
                                        <option value="Sakit">Sakit</option>
                                        <option value="Izin">Izin</option>
                                        <option value="Alpha">Alpha</option>
                                    </select>
                                </div>
                                <div class="col-7">
                                    <label class="form-label small fw-semibold">Keterangan</label>
                                    <input type="text" name="keterangan" class="form-control" placeholder="Opsional">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-sman-green w-100 rounded-pill fw-semibold py-2">
                                <i class="bi bi-check2-circle me-1"></i>Simpan Absensi
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Daftar Tugas Terbaru --}}
            <div class="col-lg-6">
                <div class="card portal-card h-100">
                    <div class="card-header head-green py-3 px-4 fw-bold d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-list-task me-2" style="color: var(--sman-gold);"></i>Daftar Tugas Terbaru</span>
                        <span class="badge bg-white text-success rounded-pill">{{ $daftarTugas->count() }} Data</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="ps-3">Judul</th>
                                        <th>Kelas</th>
                                        <th class="pe-3 text-end">Batas Waktu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($daftarTugas as $t)
                                        @php $tAttr = $t->getAttributes(); @endphp
                                        <tr>
                                            <td class="ps-3 fw-semibold">{{ $tAttr['judul'] ?? '-' }}</td>
                                            <td>
                                                <span class="badge rounded-pill px-2 text-white" style="background-color: var(--sman-navy);">
                                                    {{ $t->kelas->nama_kelas ?? ('Kelas #' . ($tAttr['kelas_id'] ?? '-')) }}
                                                </span>
                                            </td>
                                            <td class="pe-3 text-end small">{{ $tAttr['batas_waktu'] ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-3">Belum ada tugas.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Daftar Pengumpulan Tugas Siswa --}}
            <div class="col-12">
                <div class="card portal-card">
                    <div class="card-header head-navy py-3 px-4 fw-bold d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-inbox-fill me-2" style="color: var(--sman-gold);"></i>Daftar Pengumpulan Tugas Siswa</span>
                        <span class="badge rounded-pill px-3 text-dark" style="background-color: var(--sman-gold);">{{ $daftarPengumpulan->count() }} Pengumpulan</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="ps-3">Siswa</th>
                                        <th>Tugas</th>
                                        <th>Status</th>
                                        <th>Catatan & Lampiran</th>
                                        <th class="pe-3 text-end">Waktu Kumpul</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($daftarPengumpulan as $kmp)
                                        @php
                                            $namaSiswa = $mapNamaSiswa[$kmp->siswa_id ?? null]
                                                ?? $mapNamaUser[$kmp->user_id ?? null]
                                                ?? ('Siswa #' . ($kmp->siswa_id ?? $kmp->user_id ?? '-'));
                                            $judulTugas = $mapJudulTugas[$kmp->tugas_id ?? null]
                                                ?? ('Tugas #' . ($kmp->tugas_id ?? '-'));
                                        @endphp
                                        <tr>
                                            <td class="ps-3 fw-semibold">{{ $namaSiswa }}</td>
                                            <td>{{ $judulTugas }}</td>
                                            <td><span class="badge bg-success rounded-pill px-3">{{ $kmp->status ?? 'Dikumpulkan' }}</span></td>
                                            <td class="small">
                                                <div>{{ $kmp->catatan_jawaban ?? '-' }}</div>
                                                @if(!empty($kmp->link_atau_file))
                                                    <a href="{{ str_starts_with($kmp->link_atau_file, 'http') ? $kmp->link_atau_file : asset('storage/' . $kmp->link_atau_file) }}"
                                                       target="_blank" class="badge bg-light text-primary border text-decoration-none mt-1">
                                                        <i class="bi bi-paperclip me-1"></i>{{ $kmp->link_atau_file }}
                                                    </a>
                                                @endif
                                            </td>
                                            <td class="pe-3 text-end small text-muted">{{ $kmp->dikumpulkan_pada ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-3">Belum ada siswa yang mengumpulkan tugas.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Rekap Nilai Siswa Terbaru --}}
            <div class="col-12">
                <div class="card portal-card">
                    <div class="card-header head-green py-3 px-4 fw-bold d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-table me-2" style="color: var(--sman-gold);"></i>Rekap Nilai Siswa Terbaru</span>
                        <span class="badge bg-white text-success rounded-pill">{{ $daftarNilai->count() }} Data</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="ps-3">Siswa</th>
                                        <th>Kelas</th>
                                        <th>Mata Pelajaran</th>
                                        <th class="text-center">Tugas</th>
                                        <th class="text-center">UTS</th>
                                        <th class="text-center">UAS</th>
                                        <th class="pe-3 text-center">Nilai Akhir</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($daftarNilai as $n)
                                        @php $attr = $n->getAttributes(); @endphp
                                        <tr>
                                            <td class="ps-3 fw-semibold">{{ $n->siswa->nama ?? ('Siswa #' . ($attr['siswa_id'] ?? '-')) }}</td>
                                            <td>{{ $n->siswa->kelas->nama_kelas ?? '-' }}</td>
                                            <td>{{ $n->mataPelajaran->nama_mapel ?? ($attr['jenis_nilai'] ?? '-') }}</td>
                                            <td class="text-center">{{ $attr['nilai_tugas'] ?? '-' }}</td>
                                            <td class="text-center">{{ $attr['nilai_uts'] ?? '-' }}</td>
                                            <td class="text-center">{{ $attr['nilai_uas'] ?? '-' }}</td>
                                            <td class="pe-3 text-center">
                                                <span class="badge bg-success rounded-pill px-3">
                                                    {{ $attr['nilai_akhir'] ?? $attr['nilai'] ?? $attr['skor'] ?? '-' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-3">Belum ada data nilai.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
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