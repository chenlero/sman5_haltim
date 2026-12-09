@extends('layouts.frontend')

@section('title', 'Data Guru & Tenaga Kependidikan - SMA Negeri 5 Halmahera Timur')

@section('content')
    <section class="bg-blue-primary text-white py-4">
        <div class="container">
            <h2 class="fw-bold mb-1">Direktori Guru & Tenaga Kependidikan</h2>
            <p class="text-white-50 mb-0">Tenaga pendidik dan staf administrasi SMA Negeri 5 Halmahera Timur</p>
        </div>
    </section>

    <div class="container py-5">
        <!-- Form Pencarian -->
        <form action="{{ route('guru') }}" method="GET" class="row g-2 mb-5">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Cari nama guru atau jabatan..." value="{{ $search }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-search me-1"></i> Cari</button>
                @if($search)
                    <a href="{{ route('guru') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>

        <!-- Daftar Guru -->
        <h4 class="section-title mb-4">Tenaga Pendidik (Guru)</h4>
        <div class="row g-4 mb-5">
            @forelse($gurus as $guru)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card border-0 shadow-sm rounded-4 h-100 text-center overflow-hidden card-hover">
                        @if($guru->foto)
                            <img src="{{ asset('storage/' . $guru->foto) }}" class="card-img-top" alt="{{ $guru->nama }}" style="height: 230px; object-fit: cover;">
                        @else
                            <div class="bg-blue-soft text-primary d-flex align-items-center justify-content-center" style="height: 230px;">
                                <i class="bi bi-person-badge" style="font-size: 4.5rem;"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <h6 class="fw-bold text-dark mb-1">{{ $guru->nama }}</h6>
                            <div class="small text-primary fw-semibold mb-1">{{ $guru->jabatan ?? 'Guru Mata Pelajaran' }}</div>
                            <div class="small text-muted">NIP: {{ $guru->nip ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center">Belum ada data guru yang ditampilkan.</div>
                </div>
            @endforelse
        </div>

        <!-- Daftar Tenaga Kependidikan -->
        <h4 class="section-title mb-4">Tenaga Kependidikan (Staf & TU)</h4>
        <div class="row g-4">
            @forelse($tendiks as $tendik)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card border-0 shadow-sm rounded-4 h-100 text-center overflow-hidden card-hover">
                        @if($tendik->foto)
                            <img src="{{ asset('storage/' . $tendik->foto) }}" class="card-img-top" alt="{{ $tendik->nama }}" style="height: 230px; object-fit: cover;">
                        @else
                            <div class="bg-blue-soft text-primary d-flex align-items-center justify-content-center" style="height: 230px;">
                                <i class="bi bi-person-workspace" style="font-size: 4.5rem;"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <h6 class="fw-bold text-dark mb-1">{{ $tendik->nama }}</h6>
                            <div class="small text-primary fw-semibold mb-1">{{ $tendik->jabatan ?? 'Staf Kependidikan' }}</div>
                            <div class="small text-muted">NIP: {{ $tendik->nip ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center">Belum ada data tenaga kependidikan yang ditampilkan.</div>
                </div>
            @endforelse
        </div>
    </div>
@endsection