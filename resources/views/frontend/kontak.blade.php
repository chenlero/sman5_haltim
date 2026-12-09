@extends('layouts.frontend')

@section('title', 'Kontak & Lokasi - ' . ($profil->nama_sekolah ?? 'SMA Negeri 5 Halmahera Timur'))

@section('content')
    <section class="bg-blue-primary text-white py-4">
        <div class="container">
            <h2 class="fw-bold mb-1">Kontak & Lokasi Sekolah</h2>
            <p class="text-white-50 mb-0">Informasi alamat resmi dan peta lokasi {{ $profil->nama_sekolah ?? 'SMA Negeri 5 Halmahera Timur' }}</p>
        </div>
    </section>

    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <h4 class="section-title mb-4">Hubungi Kami</h4>

                        <div class="d-flex gap-3 mb-4">
                            <div class="bg-blue-soft text-primary rounded-3 p-3 h-100">
                                <i class="bi bi-geo-alt-fill fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Alamat Sekolah</h6>
                                <p class="text-muted small mb-0">{{ $profil->alamat ?? 'Kabupaten Halmahera Timur, Provinsi Maluku Utara' }}</p>
                            </div>
                        </div>

                        <div class="d-flex gap-3 mb-4">
                            <div class="bg-blue-soft text-primary rounded-3 p-3 h-100">
                                <i class="bi bi-telephone-fill fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Telepon</h6>
                                <p class="text-muted small mb-0">{{ $profil->telepon ?? '-' }}</p>
                            </div>
                        </div>

                        <div class="d-flex gap-3 mb-4">
                            <div class="bg-blue-soft text-primary rounded-3 p-3 h-100">
                                <i class="bi bi-envelope-fill fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Email Resmi</h6>
                                <p class="text-muted small mb-0">{{ $profil->email ?? 'info@sman5haltim.sch.id' }}</p>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <div class="bg-blue-soft text-primary rounded-3 p-3 h-100">
                                <i class="bi bi-clock-fill fs-4"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Jam Operasional</h6>
                                <p class="text-muted small mb-0">Senin – Sabtu: 07.15 – 14.30 WIT</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h5 class="fw-bold mb-0"><i class="bi bi-map text-primary me-2"></i>Peta Lokasi (Google Maps)</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="ratio ratio-16x9 rounded-3 overflow-hidden border">
                            <iframe
                                src="{{ $profil->google_maps_embed ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d510599.1396191848!2d128.0815!3d1.1825!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x329c716670000001%3A0x1!2sKabupaten%20Halmahera%20Timur%2C%20Maluku%20Utara!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid' }}"
                                style="border:0;" allowfullscreen="" loading="lazy">
                            </iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection