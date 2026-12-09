<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Galeri - SMA Negeri 5 Halmahera Timur</title>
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
                        <i class="bi bi-image me-1"></i> Tambah Galeri
                    </div>
                    <div class="card-body p-4 pt-2">
                        <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Judul / Kegiatan</label>
                                <input type="text" name="judul" class="form-control" required placeholder="Contoh: Upacara Bendera">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Upload Foto</label>
                                <input type="file" name="gambar" class="form-control" accept="image/*">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Atau Path / URL Gambar</label>
                                <input type="text" name="gambar_url" class="form-control" placeholder="images/logo-maluku-utara.png">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Tanggal</label>
                                <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Keterangan</label>
                                <textarea name="keterangan" rows="3" class="form-control" placeholder="Opsional..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-success w-100 rounded-pill fw-semibold">Simpan Galeri</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white fw-bold text-success pt-3 px-4 border-bottom-0">
                        <i class="bi bi-images me-1"></i> Daftar Galeri
                    </div>
                    <div class="card-body p-4 pt-2 table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Preview</th>
                                    <th>Judul & Keterangan</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($galeris as $i => $g)
                                    @php
                                        $attr = $g->getAttributes();
                                        $imgRaw = $attr['gambar'] ?? $attr['foto'] ?? $attr['url'] ?? null;
                                        $imgSrc = null;
                                        if ($imgRaw) {
                                            if (str_starts_with($imgRaw, 'http')) {
                                                $imgSrc = $imgRaw;
                                            } elseif (file_exists(public_path($imgRaw))) {
                                                $imgSrc = asset($imgRaw);
                                            } elseif (file_exists(public_path('storage/' . $imgRaw))) {
                                                $imgSrc = asset('storage/' . $imgRaw);
                                            }
                                        }
                                    @endphp
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>
                                            @if($imgSrc)
                                                <img src="{{ $imgSrc }}" alt="Galeri" style="height: 48px; width: 68px; object-fit: cover;" class="rounded border">
                                            @else
                                                <span class="badge bg-light text-muted border">Tanpa Foto</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="fw-semibold">{{ $attr['judul'] ?? $attr['nama_kegiatan'] ?? ('Galeri #' . $g->id) }}</div>
                                            <small class="text-muted">{{ $attr['keterangan'] ?? $attr['deskripsi'] ?? '-' }}</small>
                                        </td>
                                        <td class="text-end">
                                            <form action="{{ route('admin.galeri.destroy', $g->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus item galeri ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted py-3">Belum ada item galeri.</td></tr>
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