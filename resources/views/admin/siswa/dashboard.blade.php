<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Siswa - SMA Negeri 5 Halmahera Timur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <span class="navbar-brand fw-bold"><i class="bi bi-mortarboard me-2"></i>Portal Siswa • SMAN 5 Halmahera Timur</span>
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
        <div class="card border-0 shadow-sm rounded-4 mb-4 p-4">
            <h5 class="fw-bold text-primary mb-1">Selamat Datang, {{ $user->name }}</h5>
            <p class="text-muted mb-0">
                Kelas: <strong>{{ $siswa->kelas->nama_kelas ?? 'Belum ditentukan' }}</strong> &bull;
                NISN: <strong>{{ $siswa->nisn ?? '-' }}</strong>
            </p>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-bar-chart-line me-2"></i>Daftar Nilai Akademik</h6>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr><th>Mata Pelajaran</th><th>Tugas</th><th>UTS</th><th>UAS</th><th>Nilai Akhir</th></tr>
                            </thead>
                            <tbody>
                                @forelse($nilais as $n)
                                    <tr>
                                        <td class="fw-semibold">{{ $n->mataPelajaran->nama_mapel ?? '-' }}</td>
                                        <td>{{ $n->nilai_tugas }}</td>
                                        <td>{{ $n->nilai_uts }}</td>
                                        <td>{{ $n->nilai_uas }}</td>
                                        <td><span class="badge bg-primary">{{ $n->nilai_akhir }}</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada nilai yang diinput guru.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-calendar-check me-2"></i>Riwayat Kehadiran</h6>
                    <ul class="list-group list-group-flush">
                        @forelse($absensis as $abs)
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <span>{{ \Carbon\Carbon::parse($abs->tanggal)->format('d M Y') }}</span>
                                <span class="badge {{ $abs->status == 'Hadir' ? 'bg-success' : ($abs->status == 'Alpha' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                    {{ $abs->status }}
                                </span>
                            </li>
                        @empty
                            <li class="list-group-item px-0 text-muted small text-center">Belum ada catatan kehadiran.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>