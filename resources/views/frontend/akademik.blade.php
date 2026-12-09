@extends('layouts.frontend')

@section('title', 'Informasi Mata Pelajaran - SMA Negeri 5 Halmahera Timur')

@section('content')
    <section class="bg-blue-primary text-white py-4">
        <div class="container">
            <h2 class="fw-bold mb-1">Informasi Akademik & Mata Pelajaran</h2>
            <p class="text-white-50 mb-0">Struktur kurikulum dan daftar mata pelajaran yang diajarkan</p>
        </div>
    </section>

    <div class="container py-5">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-blue-primary text-white">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Kode Mapel</th>
                            <th>Nama Mata Pelajaran</th>
                            <th>Kelompok</th>
                            <th>KKM</th>
                            <th>Guru Pengampu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mapels as $index => $mapel)
                            <tr>
                                <td class="ps-4">{{ $index + 1 }}</td>
                                <td class="fw-semibold text-primary">{{ $mapel->kode_mapel }}</td>
                                <td class="fw-bold">{{ $mapel->nama_mapel }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $mapel->kelompok }}</span></td>
                                <td><span class="badge bg-primary">{{ $mapel->kkm }}</span></td>
                                <td>{{ $mapel->guru->nama ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Data mata pelajaran belum ditambahkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection