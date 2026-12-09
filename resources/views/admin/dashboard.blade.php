@extends('layouts.admin')

@section('page_title', 'Dashboard Administrator')

@push('styles')
<style>
    .admin-hero {
        background: linear-gradient(120deg, var(--sman-navy) 0%, #0f3b68 52%, var(--sman-green) 100%);
        color: #ffffff;
        border: 0;
        border-radius: 20px;
        box-shadow: 0 12px 28px rgba(11, 37, 69, 0.16);
    }
    .admin-stat {
        border: 0;
        border-radius: 16px;
        color: #ffffff;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
    }
    .stat-bg-green { background: linear-gradient(135deg, #008744 0%, #00a854 100%); }
    .stat-bg-navy  { background: linear-gradient(135deg, #0B2545 0%, #1d4ed8 100%); }
    .stat-bg-teal  { background: linear-gradient(135deg, #0f766e 0%, #0d9488 100%); }
    .stat-bg-gold  { background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%); }

    .admin-card {
        border: 0;
        border-radius: 18px;
        box-shadow: 0 8px 24px rgba(11, 37, 69, 0.06);
        overflow: hidden;
    }
    .admin-head-green {
        background: linear-gradient(90deg, var(--sman-green) 0%, #109e54 100%);
        color: #ffffff;
    }
    .admin-head-navy {
        background: linear-gradient(90deg, var(--sman-navy) 0%, #174378 100%);
        color: #ffffff;
    }
    .admin-head-gold {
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
</style>
@endpush

@section('content')
@php
    $st = $stats ?? [];
    $beritaList = $beritaTerbaru ?? collect();
    $agendaList = $agendaTerdekat ?? collect();
@endphp

<div class="card admin-hero mb-4">
    <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <span class="badge rounded-pill px-3 py-1 mb-2 text-dark fw-semibold" style="background-color: var(--sman-gold);">
                <i class="bi bi-shield-check me-1"></i>SMA Negeri 5 Halmahera Timur • Marimoi Ngone Futuru
            </span>
            <h4 class="fw-bold mb-1">Panel Administrator Sekolah</h4>
            <p class="mb-0 small text-light opacity-90">
                Tahun Ajaran Aktif: <strong>{{ $tahunAktif->nama_tahun ?? ($tahunAktif->tahun ?? 'Belum Diatur') }}</strong> • Kelola data akademik, SDM, akun multi-role, dan publikasi sekolah.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @if(Route::has('admin.multi-role.index'))
                <a href="{{ route('admin.multi-role.index') }}" class="btn btn-sm btn-warning fw-semibold rounded-pill px-3 text-dark">
                    <i class="bi bi-person-lines-fill me-1"></i>Akun Guru/Siswa/Ortu
                </a>
            @endif
            @if(Route::has('admin.profil.edit'))
                <a href="{{ route('admin.profil.edit') }}" class="btn btn-sm btn-outline-light fw-semibold rounded-pill px-3">
                    <i class="bi bi-bank me-1"></i>Profil Sekolah
                </a>
            @endif
        </div>
    </div>
</div>

{{-- Kartu Statistik Utama --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card admin-stat stat-bg-green h-100">
            <div class="card-body p-3">
                <div class="small opacity-75">Guru</div>
                <div class="fs-3 fw-bold">{{ $st['total_guru'] ?? 0 }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card admin-stat stat-bg-navy h-100">
            <div class="card-body p-3">
                <div class="small opacity-75">Tendik</div>
                <div class="fs-3 fw-bold">{{ $st['total_tendik'] ?? 0 }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card admin-stat stat-bg-teal h-100">
            <div class="card-body p-3">
                <div class="small opacity-75">Siswa Aktif</div>
                <div class="fs-3 fw-bold">{{ $st['total_siswa'] ?? 0 }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card admin-stat stat-bg-gold h-100">
            <div class="card-body p-3">
                <div class="small opacity-75">Kelas</div>
                <div class="fs-3 fw-bold">{{ $st['total_kelas'] ?? 0 }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card admin-stat stat-bg-green h-100">
            <div class="card-body p-3">
                <div class="small opacity-75">Mata Pelajaran</div>
                <div class="fs-3 fw-bold">{{ $st['total_mapel'] ?? 0 }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card admin-stat stat-bg-navy h-100">
            <div class="card-body p-3">
                <div class="small opacity-75">Berita</div>
                <div class="fs-3 fw-bold">{{ $st['total_berita'] ?? 0 }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Akses Cepat --}}
<div class="card admin-card mb-4">
    <div class="card-header admin-head-gold py-3 px-4 fw-bold">
        <i class="bi bi-lightning-charge-fill me-2"></i>Akses Cepat Pengelolaan Data
    </div>
    <div class="card-body p-4 bg-white">
        <div class="d-flex flex-wrap gap-2">
            @if(Route::has('admin.guru.index'))
                <a href="{{ route('admin.guru.index') }}" class="btn btn-sm btn-sman-green rounded-pill px-3 fw-semibold">
                    <i class="bi bi-person-badge me-1"></i>Guru & Tendik
                </a>
            @endif
            @if(Route::has('admin.siswa.index'))
                <a href="{{ route('admin.siswa.index') }}" class="btn btn-sm btn-sman-green rounded-pill px-3 fw-semibold">
                    <i class="bi bi-people me-1"></i>Data Siswa
                </a>
            @endif
            @if(Route::has('admin.kelas.index'))
                <a href="{{ route('admin.kelas.index') }}" class="btn btn-sm rounded-pill px-3 fw-semibold text-white" style="background-color: var(--sman-navy);">
                    <i class="bi bi-door-open me-1"></i>Data Kelas
                </a>
            @endif
            @if(Route::has('admin.mapel.index'))
                <a href="{{ route('admin.mapel.index') }}" class="btn btn-sm rounded-pill px-3 fw-semibold text-white" style="background-color: var(--sman-navy);">
                    <i class="bi bi-journal-bookmark me-1"></i>Mata Pelajaran
                </a>
            @endif
            @if(Route::has('admin.pengumuman.index'))
                <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold">
                    <i class="bi bi-megaphone me-1"></i>Pengumuman
                </a>
            @endif
            @if(Route::has('admin.galeri.index'))
                <a href="{{ route('admin.galeri.index') }}" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold">
                    <i class="bi bi-images me-1"></i>Galeri
                </a>
            @endif
            @if(Route::has('admin.fasilitas.index'))
                <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold">
                    <i class="bi bi-building me-1"></i>Fasilitas
                </a>
            @endif
        </div>
    </div>
</div>

{{-- Berita Terbaru & Agenda Terdekat --}}
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card admin-card h-100">
            <div class="card-header admin-head-green py-3 px-4 fw-bold d-flex justify-content-between align-items-center">
                <span><i class="bi bi-newspaper me-2" style="color: var(--sman-gold);"></i>Berita Terbaru</span>
                <span class="badge bg-white text-success rounded-pill">{{ $beritaList->count() }}</span>
            </div>
            <div class="card-body p-0 bg-white">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Judul Berita</th>
                                <th class="pe-3 text-end">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($beritaList as $brt)
                                <tr>
                                    <td class="ps-3 fw-semibold">{{ $brt->judul ?? ($brt->title ?? '-') }}</td>
                                    <td class="pe-3 text-end small text-muted">{{ optional($brt->created_at)->format('d M Y') ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted py-3">Belum ada berita.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card admin-card h-100">
            <div class="card-header admin-head-navy py-3 px-4 fw-bold d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-event me-2" style="color: var(--sman-gold);"></i>Agenda Terdekat</span>
                <span class="badge rounded-pill px-3 text-dark" style="background-color: var(--sman-gold);">{{ $agendaList->count() }}</span>
            </div>
            <div class="card-body p-0 bg-white">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Agenda</th>
                                <th class="pe-3 text-end">Mulai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($agendaList as $agd)
                                <tr>
                                    <td class="ps-3 fw-semibold">{{ $agd->judul ?? ($agd->nama_agenda ?? '-') }}</td>
                                    <td class="pe-3 text-end small text-muted">{{ $agd->tanggal_mulai ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted py-3">Belum ada agenda.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection