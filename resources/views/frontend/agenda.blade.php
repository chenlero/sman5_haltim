@extends('layouts.frontend')

@section('title', 'Agenda Kegiatan - SMA Negeri 5 Halmahera Timur')

@section('content')
    <section class="bg-blue-primary text-white py-4">
        <div class="container">
            <h2 class="fw-bold mb-1">Agenda Kegiatan Sekolah</h2>
            <p class="text-white-50 mb-0">Jadwal kegiatan akademik dan kesiswaan SMA Negeri 5 Halmahera Timur</p>
        </div>
    </section>

    <div class="container py-5">
        <div class="row g-4">
            @forelse($agendas as $agenda)
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-4 card-hover">
                        <div class="d-flex gap-3">
                            <div class="bg-blue-primary text-white text-center rounded-3 p-3 align-self-start" style="min-width: 80px;">
                                <div class="fw-bold fs-4 lh-1">{{ \Carbon\Carbon::parse($agenda->tanggal_mulai)->format('d') }}</div>
                                <small>{{ \Carbon\Carbon::parse($agenda->tanggal_mulai)->format('M Y') }}</small>
                            </div>
                            <div>
                                <h5 class="fw-bold text-dark mb-1">{{ $agenda->judul }}</h5>
                                <div class="small text-primary mb-2">
                                    <i class="bi bi-clock me-1"></i>{{ $agenda->waktu ?? 'Menyesuaikan' }} &bull;
                                    <i class="bi bi-geo-alt me-1"></i>{{ $agenda->lokasi ?? 'Lingkungan Sekolah' }}
                                </div>
                                <p class="text-muted small mb-0">{{ $agenda->deskripsi }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center py-5">Belum ada agenda kegiatan terjadwal.</div>
                </div>
            @endforelse
        </div>
        <div class="mt-4">{{ $agendas->links() }}</div>
    </div>
@endsection