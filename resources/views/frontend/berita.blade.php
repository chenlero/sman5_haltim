@extends('layouts.frontend')

@section('title', 'Berita Sekolah - SMA Negeri 5 Halmahera Timur')

@section('content')
    <section class="bg-blue-primary text-white py-4">
        <div class="container">
            <h2 class="fw-bold mb-1">Berita & Kegiatan Sekolah</h2>
            <p class="text-white-50 mb-0">Informasi terbaru seputar aktivitas dan prestasi SMA Negeri 5 Halmahera Timur</p>
        </div>
    </section>

    <div class="container py-5">
        <form action="{{ route('berita') }}" method="GET" class="row g-2 mb-4">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Cari judul berita..." value="{{ $search }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary px-4">Cari</button>
                @if($search)
                    <a href="{{ route('berita') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>

        <div class="row g-4">
            @forelse($beritas as $berita)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden card-hover">
                        @if($berita->gambar)
                            <img src="{{ asset('storage/' . $berita->gambar) }}" class="card-img-top" alt="{{ $berita->judul }}" style="height: 210px; object-fit: cover;">
                        @else
                            <div class="bg-blue-soft text-primary d-flex align-items-center justify-content-center" style="height: 210px;">
                                <i class="bi bi-newspaper fs-1"></i>
                            </div>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between small text-muted mb-2">
                                <span class="badge bg-primary bg-opacity-10 text-primary">{{ $berita->kategori }}</span>
                                <span>{{ $berita->created_at->format('d M Y') }}</span>
                            </div>
                            <h5 class="fw-bold text-dark">{{ Str::limit($berita->judul, 65) }}</h5>
                            <p class="text-muted small flex-grow-1">{{ Str::limit(strip_tags($berita->isi), 110) }}</p>
                            <a href="{{ route('berita.detail', $berita->slug) }}" class="btn btn-outline-primary btn-sm rounded-pill mt-2 align-self-start">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center py-5">Belum ada berita sekolah yang dipublikasikan.</div>
                </div>
            @endforelse
        </div>

        <div class="mt-4">{{ $beritas->links() }}</div>
    </div>
@endsection