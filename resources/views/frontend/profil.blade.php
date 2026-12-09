@extends('layouts.frontend')

@section('title', 'Profil Sekolah - ' . ($profil->nama_sekolah ?? 'SMA Negeri 5 Halmahera Timur'))

@section('content')
    <!-- Header Banner -->
    <section class="bg-blue-primary text-white py-4">
        <div class="container">
            <h2 class="fw-bold mb-1">Profil Sekolah</h2>
            <p class="text-white-50 mb-0">Mengenal lebih dekat {{ $profil->nama_sekolah ?? 'SMA Negeri 5 Halmahera Timur' }}</p>
        </div>
    </section>

    <div class="container py-5">
        <!-- Identitas Sekolah -->
        <div id="identitas" class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h4 class="section-title mb-4">Identitas Satuan Pendidikan</h4>
                <div class="row g-3">
                    <div class="col-md-6">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <th width="38%" class="text-muted">Nama Sekolah</th>
                                <td class="fw-semibold">: {{ $profil->nama_sekolah ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted">NPSN</th>
                                <td class="fw-semibold">: {{ $profil->npsn ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted">Akreditasi</th>
                                <td class="fw-semibold">: <span class="badge bg-primary">{{ $profil->akreditasi ?? '-' }}</span></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <th width="38%" class="text-muted">Kepala Sekolah</th>
                                <td class="fw-semibold">: {{ $profil->kepala_sekolah ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted">Telepon</th>
                                <td class="fw-semibold">: {{ $profil->telepon ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="text-muted">Email</th>
                                <td class="fw-semibold">: {{ $profil->email ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sejarah Sekolah -->
        <div id="sejarah" class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h4 class="section-title mb-3">Sejarah Singkat</h4>
                <p class="text-secondary lh-lg mb-0" style="white-space: pre-line;">
                    {{ $profil->sejarah ?? 'Sejarah sekolah belum diisi.' }}
                </p>
            </div>
        </div>

        <!-- Visi & Misi -->
        <div id="visi-misi" class="row g-4 mb-4">
            <div class="col-md-5">
                <div class="card border-0 shadow-sm rounded-4 h-100 bg-blue-soft">
                    <div class="card-body p-4">
                        <h4 class="section-title mb-3">Visi Sekolah</h4>
                        <p class="fw-semibold text-dark lh-lg mb-0" style="white-space: pre-line;">
                            "{{ $profil->visi ?? 'Visi sekolah belum diisi.' }}"
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <h4 class="section-title mb-3">Misi Sekolah</h4>
                        <div class="text-secondary lh-lg" style="white-space: pre-line;">
                            {{ $profil->misi ?? 'Misi sekolah belum diisi.' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Struktur Organisasi -->
        <div id="struktur" class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 text-center">
                <div class="text-start">
                    <h4 class="section-title mb-4">Struktur Organisasi Sekolah</h4>
                </div>
                @if(!empty($profil->gambar_struktur))
                    <img src="{{ asset('storage/' . $profil->gambar_struktur) }}" alt="Struktur Organisasi" class="img-fluid rounded-3 shadow-sm">
                @else
                    <div class="bg-light rounded-4 p-5 text-muted">
                        <i class="bi bi-diagram-3 fs-1 d-block mb-2 text-primary"></i>
                        Bagan Struktur Organisasi dapat diunggah melalui Dashboard Administrator pada menu <strong>Profil & Logo Sekolah</strong>.
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
