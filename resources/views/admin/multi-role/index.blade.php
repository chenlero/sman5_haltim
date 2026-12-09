@extends('layouts.admin')

@section('title', 'Akun Guru, Siswa & Orang Tua')
@section('page_title', 'Manajemen Akun Login Guru, Siswa & Orang Tua')

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h6 class="fw-bold text-primary mb-0"><i class="bi bi-person-plus me-2"></i>Buat Akun Login Baru</h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.multi-role.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Peran (Role)</label>
                            <select name="role" id="roleSelect" class="form-select" required>
                                <option value="guru" {{ old('role') == 'guru' ? 'selected' : '' }}>Guru</option>
                                <option value="siswa" {{ old('role') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                                <option value="orang_tua" {{ old('role') == 'orang_tua' ? 'selected' : '' }}>Orang Tua</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Pengguna / Wali</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Nama lengkap" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Email Login Pribadi</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="contoh: guru@sekolah.sch.id" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Password Awal</label>
                            <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                        </div>

                        <div class="mb-3" id="fieldGuru">
                            <label class="form-label small fw-semibold">Hubungkan dengan Data Guru</label>
                            <select name="guru_id" class="form-select">
                                <option value="">-- Pilih Guru --</option>
                                @foreach($gurus as $g)
                                    <option value="{{ $g->id }}" {{ old('guru_id') == $g->id ? 'selected' : '' }}>{{ $g->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div id="fieldSiswaWrapper">
                            <div class="mb-3" id="fieldSiswa">
                                <label class="form-label small fw-semibold">Hubungkan dengan Data Siswa / Anak</label>
                                <select name="siswa_id" class="form-select">
                                    <option value="">-- Pilih Siswa --</option>
                                    @foreach($siswas as $s)
                                        <option value="{{ $s->id }}" {{ old('siswa_id') == $s->id ? 'selected' : '' }}>{{ $s->nama }} ({{ $s->nisn }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3" id="fieldOrtuExtra" style="display: none;">
                                <label class="form-label small fw-semibold">Hubungan dengan Siswa</label>
                                <select name="hubungan" class="form-select">
                                    <option value="Ayah">Ayah</option>
                                    <option value="Ibu">Ibu</option>
                                    <option value="Wali">Wali</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 rounded-pill">Buat Akun</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">Daftar Akun Guru, Siswa & Orang Tua</h6>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr><th>Nama</th><th>Email</th><th>Role</th><th>Keterkaitan</th><th class="text-end">Aksi</th></tr>
                            </thead>
                            <tbody>
                                @forelse($users as $u)
                                    <tr>
                                        <td class="fw-semibold">{{ $u->name }}</td>
                                        <td>{{ $u->email }}</td>
                                        <td><span class="badge bg-primary">{{ str_replace('_', ' ', strtoupper($u->role)) }}</span></td>
                                        <td class="small text-muted">
                                            @if($u->role === 'orang_tua' && $u->orangTua?->siswa)
                                                Anak: {{ $u->orangTua->siswa->nama }} ({{ $u->orangTua->hubungan }})
                                            @elseif($u->role === 'siswa' && $u->siswa)
                                                Siswa: {{ $u->siswa->nama }}
                                            @elseif($u->role === 'guru' && $u->guru)
                                                Guru: {{ $u->guru->nama }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <form action="{{ route('admin.multi-role.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus akun ini?')">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada akun guru, siswa, atau orang tua.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function toggleRoleFields() {
        const role = document.getElementById('roleSelect').value;
        const fieldGuru = document.getElementById('fieldGuru');
        const fieldSiswaWrapper = document.getElementById('fieldSiswaWrapper');
        const fieldOrtuExtra = document.getElementById('fieldOrtuExtra');

        fieldGuru.style.display = role === 'guru' ? 'block' : 'none';
        fieldSiswaWrapper.style.display = (role === 'siswa' || role === 'orang_tua') ? 'block' : 'none';
        fieldOrtuExtra.style.display = role === 'orang_tua' ? 'block' : 'none';
    }

    document.getElementById('roleSelect').addEventListener('change', toggleRoleFields);
    toggleRoleFields();
</script>
@endpush