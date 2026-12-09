@extends('layouts.admin')

@section('title', 'Pengaturan Akun Admin')
@section('page_title', 'Pengaturan Akun Administrator')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h6 class="fw-bold text-primary mb-0"><i class="bi bi-shield-lock me-2"></i>Ubah Profil & Kata Sandi Admin</h6>
                </div>
                <div class="card-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger small">{{ $errors->first() }}</div>
                    @endif

                    <form action="{{ route('admin.akun.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Alamat Email Login</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        </div>

                        <hr class="my-4">
                        <p class="small text-muted mb-3">Kosongkan kolom kata sandi di bawah jika Anda tidak ingin mengganti password.</p>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Kata Sandi Baru</label>
                            <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter">
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Ulangi Kata Sandi Baru</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Ketik ulang kata sandi baru">
                        </div>

                        <button type="submit" class="btn btn-primary px-4 rounded-pill fw-semibold">
                            <i class="bi bi-check-circle me-1"></i> Simpan Akun
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection