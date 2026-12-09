@extends('layouts.frontend')

@section('title', 'Data Siswa & Kelas - SMA Negeri 5 Halmahera Timur')

@section('content')
    <section class="bg-blue-primary text-white py-4">
        <div class="container">
            <h2 class="fw-bold mb-1">Data Siswa & Rombongan Kelas</h2>
            <p class="text-white-50 mb-0">
                Tahun Ajaran Aktif: {{ $tahunAktif ? $tahunAktif->tahun . ' - Semester ' . $tahunAktif->semester : '2026/2027' }}
            </p>
        </div>
    </section>

    <div class="container py-5">
        <!-- Ringkasan Data Kelas -->
        <h4 class="section-title mb-4">Daftar Rombongan Kelas</h4>
        <div class="row g-3 mb-5">
            @forelse($daftarKelas as $kls)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card border-0 shadow-sm rounded-4 h-100 card-hover">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-primary">Kelas {{ $kls->tingkat }}</span>
                                <span class="small text-muted fw-semibold">{{ $kls->siswas_count }} Siswa</span>
                            </div>
                            <h5 class="fw-bold text-dark mb-1">{{ $kls->nama_kelas }}</h5>
                            <div class="small text-muted">Jurusan: {{ $kls->jurusan ?? 'Umum' }}</div>
                            <div class="small text-primary mt-2">
                                <i class="bi bi-person-check me-1"></i>Wali: {{ $kls->waliKelas->nama ?? 'Belum ditentukan' }}
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center">Data kelas belum tersedia.</div>
                </div>
            @endforelse
        </div>

        <!-- Tabel Data Siswa -->
        <h4 class="section-title mb-4">Direktori Siswa Aktif</h4>
        <form action="{{ route('siswa') }}" method="GET" class="row g-2 mb-4">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari nama atau NISN siswa..." value="{{ $search }}">
            </div>
            <div class="col-md-3">
                <select name="kelas_id" class="form-select">
                    <option value="">-- Semua Kelas --</option>
                    @foreach($daftarKelas as $kls)
                        <option value="{{ $kls->id }}" {{ $kelasId == $kls->id ? 'selected' : '' }}>{{ $kls->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary px-4">Filter</button>
                <a href="{{ route('siswa') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-blue-primary text-white">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>NISN</th>
                            <th>Nama Lengkap</th>
                            <th>L/P</th>
                            <th>Kelas</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($siswas as $index => $siswa)
                            <tr>
                                <td class="ps-4">{{ $siswas->firstItem() + $index }}</td>
                                <td>{{ $siswa->nisn }}</td>
                                <td class="fw-semibold">{{ $siswa->nama }}</td>
                                <td>{{ $siswa->jenis_kelamin }}</td>
                                <td><span class="badge bg-blue-soft text-primary">{{ $siswa->kelas->nama_kelas ?? '-' }}</span></td>
                                <td><span class="badge bg-success">{{ $siswa->status }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada data siswa ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">{{ $siswas->links() }}</div>
    </div>
@endsection