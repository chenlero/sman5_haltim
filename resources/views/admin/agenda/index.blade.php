@extends('layouts.admin')

@section('title', 'Kelola Agenda Kegiatan')
@section('page_title', 'Manajemen Agenda Kegiatan Sekolah')

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h6 class="fw-bold text-primary mb-0"><i class="bi bi-plus-circle me-2"></i>Tambah Agenda</h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.agenda.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Kegiatan</label>
                            <input type="text" name="judul" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Tanggal Selesai (Opsional)</label>
                            <input type="date" name="tanggal_selesai" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Waktu</label>
                            <input type="text" name="waktu" class="form-control" placeholder="Contoh: 08:00 - 12:00 WIT">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Lokasi</label>
                            <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Aula SMAN 5 Haltim">
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Deskripsi Singkat</label>
                            <textarea name="deskripsi" rows="3" class="form-control"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 rounded-pill">Simpan Agenda</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Kegiatan</th>
                                    <th>Waktu & Lokasi</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($agendas as $a)
                                    <tr>
                                        <td><span class="badge bg-primary">{{ \Carbon\Carbon::parse($a->tanggal_mulai)->format('d M Y') }}</span></td>
                                        <td class="fw-bold">{{ $a->judul }}</td>
                                        <td class="small text-muted">{{ $a->waktu ?? '-' }}<br>{{ $a->lokasi ?? '-' }}</td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editAgenda{{ $a->id }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form action="{{ route('admin.agenda.destroy', $a->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus agenda ini?')">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Modal Edit Agenda -->
                                    <div class="modal fade" id="editAgenda{{ $a->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form action="{{ route('admin.agenda.update', $a->id) }}" method="POST" class="modal-content">
                                                @csrf @method('PUT')
                                                <div class="modal-header">
                                                    <h6 class="modal-title fw-bold">Edit Agenda</h6>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-semibold">Nama Kegiatan</label>
                                                        <input type="text" name="judul" class="form-control" value="{{ $a->judul }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-semibold">Tanggal Mulai</label>
                                                        <input type="date" name="tanggal_mulai" class="form-control" value="{{ $a->tanggal_mulai }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-semibold">Waktu</label>
                                                        <input type="text" name="waktu" class="form-control" value="{{ $a->waktu }}">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-semibold">Lokasi</label>
                                                        <input type="text" name="lokasi" class="form-control" value="{{ $a->lokasi }}">
                                                    </div>
                                                    <div>
                                                        <label class="form-label small fw-semibold">Deskripsi</label>
                                                        <textarea name="deskripsi" rows="3" class="form-control">{{ $a->deskripsi }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary btn-sm px-4">Update</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada agenda kegiatan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $agendas->links() }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection