@extends('layouts.app')

@section('title', 'Dashboard Orang Tua')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ asset('images/logo-maluku-utara.png') }}" alt="Logo" height="48">
            <div>
                <h4 class="fw-bold mb-0">Portal Orang Tua - SMA Negeri 5 Halmahera Timur</h4>
                <small class="text-muted">
                    Wali: {{ $orangTua->nama ?? $user->name }}
                    @if($anak)
                        - Anak: <strong>{{ $anak->nama }}</strong> (Kelas: {{ $anak->kelas->nama_kelas ?? 'Belum Diatur' }})
                    @else
                        - <span class="text-warning">Data anak belum terhubung</span>
                    @endif
                </small>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </button>
        </form>
    </div>

    @if(!$anak)
        <div class="alert alert-warning border-0 shadow-sm">
            Akun orang tua ini belum tertaut ke data siswa. Silakan hubungkan melalui menu <strong>Akun Guru/Siswa/Ortu</strong> di panel Admin.
        </div>
    @endif

    <!-- Jadwal Pelajaran Anak -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-success text-white fw-semibold">
            <i class="bi bi-calendar-week me-1"></i> Jadwal Pelajaran Anak
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Hari</th>
                        <th>Jam Ke</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru</th>
                        <th>Ruang</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwals as $j)
                        <tr>
                            <td>{{ $j->hari }}</td>
                            <td>{{ $j->jam_ke }}</td>
                            <td>{{ $j->mataPelajaran->nama_mapel ?? '-' }}</td>
                            <td>{{ $j->guru->nama ?? '-' }}</td>
                            <td>{{ $j->ruang ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada jadwal pelajaran untuk dipantau.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="row g-4">
        <!-- Materi -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold">
                    <i class="bi bi-book me-1 text-success"></i> Materi Pembelajaran
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @forelse($materis as $mat)
                            <li class="list-group-item">
                                <div class="fw-semibold">{{ $mat->judul }}</div>
                                <small class="text-muted d-block">
                                    {{ $mat->mataPelajaran->nama_mapel ?? 'Mapel' }} • {{ $mat->guru->nama ?? 'Guru' }}
                                </small>
                                @if($mat->deskripsi)
                                    <p class="small mb-1 mt-1">{{ $mat->deskripsi }}</p>
                                @endif
                                @if($mat->link_atau_file)
                                    <span class="badge bg-light text-dark border">{{ $mat->link_atau_file }}</span>
                                @endif
                            </li>
                        @empty
                            <li class="list-group-item text-muted">Belum ada materi.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <!-- Tugas -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-bold">
                    <i class="bi bi-check2-square me-1 text-primary"></i> Daftar Tugas Anak
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @forelse($tugasList as $tgs)
                            <li class="list-group-item">
                                <div class="fw-semibold">{{ $tgs->judul }}</div>
                                <small class="text-muted d-block">
                                    {{ $tgs->mataPelajaran->nama_mapel ?? 'Mapel' }}
                                    @if($tgs->batas_waktu) • Batas: {{ $tgs->batas_waktu }} @endif
                                </small>
                                @if($tgs->instruksi)
                                    <p class="small mb-0 mt-1">{{ $tgs->instruksi }}</p>
                                @endif
                            </li>
                        @empty
                            <li class="list-group-item text-muted">Belum ada tugas.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection