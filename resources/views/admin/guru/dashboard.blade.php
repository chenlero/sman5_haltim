<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Guru - SMA Negeri 5 Halmahera Timur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <span class="navbar-brand fw-bold"><i class="bi bi-person-badge me-2"></i>Portal Guru • SMAN 5 Halmahera Timur</span>
            <div class="d-flex align-items-center gap-3 text-white small">
                <span>{{ $user->name }}</span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-sm btn-light text-primary fw-semibold">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif

        <div class="row g-4">
            <!-- Form Input Nilai -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white fw-bold text-primary pt-3 px-4"><i class="bi bi-journal-check me-2"></i>Input / Perbarui Nilai Siswa</div>
                    <div class="card-body p-4">
                        <form action="{{ route('guru.nilai.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Siswa</label>
                                <select name="siswa_id" class="form-select" required>
                                    <option value="">-- Pilih Siswa --</option>
                                    @foreach($siswaAktif as $s)
                                        <option value="{{ $s->id }}">{{ $s->nama }} ({{ $s->kelas->nama_kelas ?? 'Tanpa Kelas' }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Mata Pelajaran</label>
                                <select name="mata_pelajaran_id" class="form-select" required>
                                    <option value="">-- Pilih Mapel --</option>
                                    @foreach($mapelList as $m)
                                        <option value="{{ $m->id }}">{{ $m->nama_mapel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-4"><label class="form-label small">Tugas (30%)</label><input type="number" step="0.01" name="nilai_tugas" class="form-control" min="0" max="100" required></div>
                                <div class="col-4"><label class="form-label small">UTS (30%)</label><input type="number" step="0.01" name="nilai_uts" class="form-control" min="0" max="100" required></div>
                                <div class="col-4"><label class="form-label small">UAS (40%)</label><input type="number" step="0.01" name="nilai_uas" class="form-control" min="0" max="100" required></div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Catatan Guru (Opsional)</label>
                                <input type="text" name="catatan_guru" class="form-control" placeholder="Contoh: Sangat aktif di kelas">
                            </div>
                            <button type="submit" class="btn btn-primary w-100 rounded-pill">Simpan Nilai</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Form Input Absensi -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white fw-bold text-primary pt-3 px-4"><i class="bi bi-calendar-check me-2"></i>Catat Absensi Harian Siswa</div>
                    <div class="card-body p-4">
                        <form action="{{ route('guru.absensi.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Siswa</label>
                                <select name="siswa_id" class="form-select" required>
                                    <option value="">-- Pilih Siswa --</option>
                                    @foreach($siswaAktif as $s)
                                        <option value="{{ $s->id }}">{{ $s->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label class="form-label small fw-semibold">Kelas</label>
                                    <select name="kelas_id" class="form-select" required>
                                        @foreach($kelasList as $k)
                                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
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
                            <button type="submit" class="btn btn-primary w-100 rounded-pill">Simpan Absensi</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Rekap Nilai Terbaru -->
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white fw-bold pt-3 px-4">Rekap Nilai Siswa Terbaru</div>
                    <div class="card-body p-4 table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr><th>Siswa</th><th>Kelas</th><th>Mata Pelajaran</th><th>Tugas</th><th>UTS</th><th>UAS</th><th>Nilai Akhir</th></tr>
                            </thead>
                            <tbody>
                                @forelse($nilais as $n)
                                    <tr>
                                        <td class="fw-semibold">{{ $n->siswa->nama ?? '-' }}</td>
                                        <td>{{ $n->siswa->kelas->nama_kelas ?? '-' }}</td>
                                        <td>{{ $n->mataPelajaran->nama_mapel ?? '-' }}</td>
                                        <td>{{ $n->nilai_tugas }}</td>
                                        <td>{{ $n->nilai_uts }}</td>
                                        <td>{{ $n->nilai_uas }}</td>
                                        <td><span class="badge bg-primary">{{ $n->nilai_akhir }}</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="text-center text-muted py-3">Belum ada data nilai.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>