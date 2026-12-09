@extends('layouts.frontend')

@section('title', 'Galeri Foto & Video - SMA Negeri 5 Halmahera Timur')

@section('content')
    <section class="bg-blue-primary text-white py-4">
        <div class="container">
            <h2 class="fw-bold mb-1">Galeri Foto & Video</h2>
            <p class="text-white-50 mb-0">Dokumentasi kegiatan dan prestasi warga SMA Negeri 5 Halmahera Timur</p>
        </div>
    </section>

    <div class="container py-5">
        <div class="d-flex gap-2 mb-4">
            <a href="{{ route('galeri') }}" class="btn btn-sm rounded-pill px-3 {{ !$tipe ? 'btn-primary' : 'btn-outline-primary' }}">Semua</a>
            <a href="{{ route('galeri', ['tipe' => 'Foto']) }}" class="btn btn-sm rounded-pill px-3 {{ $tipe == 'Foto' ? 'btn-primary' : 'btn-outline-primary' }}">Foto</a>
            <a href="{{ route('galeri', ['tipe' => 'Video']) }}" class="btn btn-sm rounded-pill px-3 {{ $tipe == 'Video' ? 'btn-primary' : 'btn-outline-primary' }}">Video</a>
        </div>

        <div class="row g-4">
            @forelse($galeris as $item)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden card-hover">
                        @if($item->tipe == 'Foto' && $item->file_foto)
                            <img src="{{ asset('storage/' . $item->file_foto) }}" class="card-img-top" alt="{{ $item->judul }}" style="height: 220px; object-fit: cover;">
                        @elseif($item->tipe == 'Video' && $item->link_video)
                            <div class="ratio ratio-16x9 bg-dark">
                                <iframe src="{{ $item->link_video }}" allowfullscreen></iframe>
                            </div>
                        @else
                            <div class="bg-blue-soft text-primary d-flex align-items-center justify-content-center" style="height: 220px;">
                                <i class="bi bi-image fs-1"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <span class="badge bg-primary bg-opacity-10 text-primary mb-2">{{ $item->tipe }}</span>
                            <h6 class="fw-bold text-dark mb-1">{{ $item->judul }}</h6>
                            <p class="text-muted small mb-0">{{ $item->keterangan }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center py-5">Belum ada dokumentasi foto atau video di galeri.</div>
                </div>
            @endforelse
        </div>
        <div class="mt-4">{{ $galeris->links() }}</div>
    </div>
@endsection