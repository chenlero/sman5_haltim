@extends('layouts.frontend')

@section('title', $berita->judul . ' - SMA Negeri 5 Halmahera Timur')

@section('content')
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <div class="mb-3">
                        <span class="badge bg-primary me-2">{{ $berita->kategori }}</span>
                        <span class="text-muted small">
                            <i class="bi bi-calendar3 me-1"></i>{{ $berita->created_at->translatedFormat('d F Y') }} &bull;
                            <i class="bi bi-eye me-1"></i>{{ $berita->dilihat }}x dibaca
                        </span>
                    </div>
                    <h2 class="fw-bold text-dark mb-4">{{ $berita->judul }}</h2>

                    @if($berita->gambar)
                        <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="img-fluid rounded-4 mb-4 w-100" style="max-height: 420px; object-fit: cover;">
                    @endif

                    <div class="lh-lg text-secondary" style="white-space: pre-line;">
                        {{ $berita->isi }}
                    </div>

                    <hr class="my-4">
                    <a href="{{ route('berita') }}" class="btn btn-outline-primary rounded-pill px-4">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Berita
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="section-title mb-3">Berita Lainnya</h5>
                    <div class="d-flex flex-column gap-3">
                        @forelse($beritaLainnya as $lain)
                            <a href="{{ route('berita.detail', $lain->slug) }}" class="text-decoration-none border-bottom pb-2">
                                <h6 class="fw-bold text-dark mb-1">{{ Str::limit($lain->judul, 55) }}</h6>
                                <small class="text-muted">{{ $lain->created_at->format('d M Y') }}</small>
                            </a>
                        @empty
                            <p class="text-muted small mb-0">Tidak ada berita lainnya.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection