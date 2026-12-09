<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - SMA Negeri 5 Halmahera Timur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-maluku-utara.png') }}">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark border-bottom border-success border-3 shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold" href="{{ route('admin.dashboard') }}">
                <img src="{{ asset('images/logo-maluku-utara.png') }}" alt="Logo Maluku Utara" height="38" class="me-2 rounded bg-white p-1">
                <div>
                    <span class="d-block">Admin • SMAN 5 Halmahera Timur</span>
                    <small class="fw-normal text-warning" style="font-size: 0.72rem;">MARIMOI NGONE FUTURU</small>
                </div>
            </a>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-light rounded-pill px-3">Dashboard</a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-light text-dark fw-semibold rounded-pill px-3">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white fw-bold text-success pt-3 px-4 border-bottom-0">
                        <i class="bi bi-person-plus me-1"></i> Tambah Siswa
                    </div>
                    <div class="card-body p-4 pt-2">
                        <form action="{{ route('admin.siswa.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">NIS</label>
                                <input type="text" name="nis" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Kelas</label>
                                <select name="kelas_id" class="form-select">
                                    <option value="">-- Pilih Kelas --</option>
                                    @foreach($kelasList as $k)
                                        <option value="{{ $k->id }}">{{ $k->nama_kelas ?? $k->nama ?? ('Kelas #' . $k->id) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control">
                            </div>
                            <button type="submit" class="btn btn-success w-100 rounded-pill fw-semibold">Simpan Siswa</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white fw-bold text-success pt-3 px-4 border-bottom-0">
                        <i class="bi bi-people me-1"></i> Daftar Siswa
                    </div>
                    <div class="card-body p-4 pt-2 table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Nama</th>
                                    <th>NIS</th>
                                    <th>Kelas</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($siswas as $i => $s)
                                    @php $attr = $s->getAttributes(); @endphp
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td class="fw-semibold">{{ $attr['nama'] ?? $attr['nama_siswa'] ?? ('Siswa #' . $s->id) }}</td>
                                        <td>{{ $attr['nis'] ?? '-' }}</td>
                                        <td>{{ $s->kelas->nama_kelas ?? '-' }}</td>
                                        <td class="text-end">
                                            <form action="{{ route('admin.siswa.destroy', $s->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data siswa ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada data siswa.</td></tr>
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