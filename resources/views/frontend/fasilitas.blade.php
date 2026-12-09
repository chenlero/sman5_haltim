@extends('layouts.frontend')

@section('title', 'Fasilitas Sekolah - SMA Negeri 5 Halmahera Timur')

@section('content')
    <section class="bg-blue-primary text-white py-4">
        <div class="container">
            <h2 class="fw-bold mb-1">Fasilitas & Sarana Prasarana</h2>
            <p class="text-white-50 mb-0">Sarana penunjang pembelajaran di SMA Negeri 5 Halmahera Timur</p>
        </div>
    </section>

    <div class="container py-5">
        <div class="row g-4">
            @forelse($fasilitas as $item)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden card-hover">
                        @if($item->foto)
                            <img src="{{ asset('storage/' . $item->foto) }}" class="card-img-top" alt="{{ $item->nama_fasilitas }}" style="height: 210px; object-fit: cover;">
                        @else
                            <div class="bg-blue-soft text-primary d-flex align-items-center justify-content-center" style="height: 210px;">
                                <i class="bi bi-building fs-1"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-primary">Jumlah: {{ $item->jumlah }} Unit</span>
                                <span class="badge bg-success bg-opacity-10 text-success">Kondisi: {{ $item->kondisi }}</span>
                            </div>
                            <h5 class="fw-bold text-dark mb-1">{{ $item->nama_fasilitas }}</h5>
                            <p class="text-muted small mb-0">{{ $item->deskripsi }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center py-5">Data fasilitas sekolah belum ditambahkan.</div>
                </div>
            @endforelse
        </div>
    </div>
@endsection