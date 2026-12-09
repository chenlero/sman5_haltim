@extends('layouts.admin')

@section('title', 'Kelola Fasilitas Sekolah')
@section('page_title', 'Manajemen Fasilitas & Sarpras')

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h6 class="fw-bold text-primary mb-0"><i class="bi bi-plus-circle me-2"></i>Tambah Fasilitas</h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.fasilitas.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Fasilitas / Ruangan</label>
                            <input type="text" name="nama_fasilitas" class="form-control" placeholder="Contoh: Laboratorium Komputer" required>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Jumlah Unit</label>
                                <input type="number" name="jumlah" class="form-control" value="1" min="1" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Kondisi</label>
                                <select name="kondisi" class="form-select">
                                    <option value="Baik">Baik</option>
                                    <option value="Rusak Ringan">Rusak Ringan</option>
                                    <option value="Rusak Berat">Rusak Berat</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Deskripsi</label>
                            <textarea name="deskripsi" rows="3" class="form-control"></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Foto Fasilitas</label>
                            <input type="file" name="foto" class="form-control" accept="image/*">
                        </div>
                        <button type="submit" class="btn btn-primary w-100 rounded-pill">Simpan Fasilitas</button>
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
                                    <th>Foto</th>
                                    <th>Fasilitas</th>
                                    <th>Jumlah</th>
                                    <th>Kondisi</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($fasilitas as $f)
                                    <tr>
                                        <td>
                                            @if($f->foto)
                                                <img src="{{ asset('storage/' . $f->foto) }}" width="56" height="42" class="rounded object-fit-cover">
                                            @else
                                                <span class="badge bg-light text-muted border">-</span>
                                            @endif
                                        </td>
                                        <td class="fw-bold">{{ $f->nama_fasilitas }}</td>
                                        <td>{{ $f->jumlah }} Unit</td>
                                        <td><span class="badge bg-success">{{ $f->kondisi }}</span></td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editFasilitas{{ $f->id }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form action="{{ route('admin.fasilitas.destroy', $f->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus fasilitas ini?')">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Modal Edit Fasilitas -->
                                    <div class="modal fade" id="editFasilitas{{ $f->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form action="{{ route('admin.fasilitas.update', $f->id) }}" method="POST" enctype="multipart/form-data" class="modal-content">
                                                @csrf @method('PUT')
                                                <div class="modal-header">
                                                    <h6 class="modal-title fw-bold">Edit Fasilitas</h6>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-semibold">Nama Fasilitas</label>
                                                        <input type="text" name="nama_fasilitas" class="form-control" value="{{ $f->nama_fasilitas }}" required>
                                                    </div>
                                                    <div class="row g-2 mb-3">
                                                        <div class="col-6">
                                                            <label class="form-label small fw-semibold">Jumlah</label>
                                                            <input type="number" name="jumlah" class="form-control" value="{{ $f->jumlah }}" required>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="form-label small fw-semibold">Kondisi</label>
                                                            <select name="kondisi" class="form-select">
                                                                <option value="Baik" {{ $f->kondisi == 'Baik' ? 'selected' : '' }}>Baik</option>
                                                                <option value="Rusak Ringan" {{ $f->kondisi == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                                                                <option value="Rusak Berat" {{ $f->kondisi == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-semibold">Deskripsi</label>
                                                        <textarea name="deskripsi" rows="3" class="form-control">{{ $f->deskripsi }}</textarea>
                                                    </div>
                                                    <div>
                                                        <label class="form-label small fw-semibold">Ganti Foto (Opsional)</label>
                                                        <input type="file" name="foto" class="form-control" accept="image/*">
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary btn-sm px-4">Update</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data fasilitas.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $fasilitas->links() }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection