@extends('layouts.admin')

@section('title', 'Kelola Data Kelas')
@section('page_title', 'Manajemen Rombongan Kelas')

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h6 class="fw-bold text-primary mb-0"><i class="bi bi-plus-circle me-2"></i>Tambah Kelas Baru</h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.kelas.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Kelas</label>
                            <input type="text" name="nama_kelas" class="form-control" placeholder="Contoh: X IPA 1" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Tingkat</label>
                            <select name="tingkat" class="form-select" required>
                                <option value="X">Kelas X</option>
                                <option value="XI">Kelas XI</option>
                                <option value="XII">Kelas XII</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Jurusan / Peminatan</label>
                            <input type="text" name="jurusan" class="form-control" placeholder="MIPA / IPS / Kurikulum Merdeka">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Wali Kelas</label>
                            <select name="guru_id" class="form-select">
                                <option value="">-- Pilih Wali Kelas --</option>
                                @foreach($gurus as $g)
                                    <option value="{{ $g->id }}">{{ $g->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Tahun Ajaran</label>
                            <select name="tahun_ajaran_id" class="form-select">
                                <option value="">-- Pilih Tahun Ajaran --</option>
                                @foreach($tahunAjarans as $ta)
                                    <option value="{{ $ta->id }}" {{ $ta->is_aktif ? 'selected' : '' }}>{{ $ta->tahun }} ({{ $ta->semester }})</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 rounded-pill">Simpan Kelas</button>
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
                                    <th>Kelas</th>
                                    <th>Tingkat & Jurusan</th>
                                    <th>Wali Kelas</th>
                                    <th>Jumlah Siswa</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kelas as $k)
                                    <tr>
                                        <td class="fw-bold text-primary">{{ $k->nama_kelas }}</td>
                                        <td>{{ $k->tingkat }} - {{ $k->jurusan ?? 'Umum' }}</td>
                                        <td>{{ $k->waliKelas->nama ?? '-' }}</td>
                                        <td><span class="badge bg-info text-dark">{{ $k->siswas_count }} Siswa</span></td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editKelas{{ $k->id }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form action="{{ route('admin.kelas.destroy', $k->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kelas ini?')">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Modal Edit Kelas -->
                                    <div class="modal fade" id="editKelas{{ $k->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form action="{{ route('admin.kelas.update', $k->id) }}" method="POST" class="modal-content">
                                                @csrf @method('PUT')
                                                <div class="modal-header">
                                                    <h6 class="modal-title fw-bold">Edit Data Kelas</h6>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-semibold">Nama Kelas</label>
                                                        <input type="text" name="nama_kelas" class="form-control" value="{{ $k->nama_kelas }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-semibold">Tingkat</label>
                                                        <select name="tingkat" class="form-select">
                                                            <option value="X" {{ $k->tingkat == 'X' ? 'selected' : '' }}>X</option>
                                                            <option value="XI" {{ $k->tingkat == 'XI' ? 'selected' : '' }}>XI</option>
                                                            <option value="XII" {{ $k->tingkat == 'XII' ? 'selected' : '' }}>XII</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-semibold">Jurusan</label>
                                                        <input type="text" name="jurusan" class="form-control" value="{{ $k->jurusan }}">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label small fw-semibold">Wali Kelas</label>
                                                        <select name="guru_id" class="form-select">
                                                            <option value="">-- Pilih Wali Kelas --</option>
                                                            @foreach($gurus as $g)
                                                                <option value="{{ $g->id }}" {{ $k->guru_id == $g->id ? 'selected' : '' }}>{{ $g->nama }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="form-label small fw-semibold">Tahun Ajaran</label>
                                                        <select name="tahun_ajaran_id" class="form-select">
                                                            <option value="">-- Pilih Tahun Ajaran --</option>
                                                            @foreach($tahunAjarans as $ta)
                                                                <option value="{{ $ta->id }}" {{ $k->tahun_ajaran_id == $ta->id ? 'selected' : '' }}>{{ $ta->tahun }} ({{ $ta->semester }})</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary btn-sm px-4">Update</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data kelas.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection