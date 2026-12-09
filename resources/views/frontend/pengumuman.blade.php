@extends('layouts.frontend')

@section('title', 'Pengumuman Sekolah - SMA Negeri 5 Halmahera Timur')

@section('content')
    <section class="bg-blue-primary text-white py-4">
        <div class="container">
            <h2 class="fw-bold mb-1">Pengumuman Resmi Sekolah</h2>
            <p class="text-white-50 mb-0">Informasi penting untuk siswa, guru, dan orang tua/wali murid</p>
        </div>
    </section>

    <div class="container py-5">
        <div class="row g-4">
            @forelse($pengumumans as $item)
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 p-4 card-hover">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-2 gap-2">
                            <h5 class="fw-bold text-blue-primary mb-0">{{ $item->judul }}</h5>
                            <span class="badge bg-primary rounded-pill align-self-start">
                                <i class="bi bi-calendar-event me-1"></i> {{ \Carbon\Carbon::parse($item->tanggal_publish)->translatedFormat('d F Y') }}
                            </span>
                        </div>
                        <p class="text-secondary mb-3" style="white-space: pre-line;">{{ $item->isi }}</p>
                        @if($item->file_lampiran)
                            <div>
                                <a href="{{ asset('storage/' . $item->file_lampiran) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill">
                                    <i class="bi bi-file-earmark-arrow-down me-1"></i> Unduh Lampiran
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center py-5">Belum ada pengumuman resmi yang dipublikasikan.</div>
                </div>
            @endforelse
        </div>
        <div class="mt-4">{{ $pengumumans->links() }}</div>
    </div>
@endsection