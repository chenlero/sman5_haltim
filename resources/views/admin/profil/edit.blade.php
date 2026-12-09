@extends('layouts.admin')

@section('title', 'Profil & Logo Sekolah')
@section('page_title', 'Pengaturan Profil & Logo Sekolah')

@section('content')
    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm">
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <!-- Identitas Website & Logo -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h6 class="fw-bold text-primary mb-0"><i class="bi bi-image me-2"></i>Logo & Identitas Website</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3 text-center">
                            @if($setting->logo)
                                <img src="{{ asset('storage/' . $setting->logo) }}" alt="Logo Sekolah" class="img-thumbnail mb-2" style="max-height: 110px;">
                            @elseif(file_exists(public_path('images/logo-sekolah.png')))
                                <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo Sekolah" class="img-thumbnail mb-2" style="max-height: 110px;">
                            @endif
                            <div>
                                <label class="form-label small fw-semibold d-block text-start">Unggah Logo Resmi Sekolah (PNG/JPG)</label>
                                <input type="file" name="logo" class="form-control form-control-sm" accept="image/*">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Unggah Favicon Browser (Opsional)</label>
                            <input type="file" name="favicon" class="form-control form-control-sm" accept="image/*">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Website</label>
                            <input type="text" name="nama_website" class="form-control" value="{{ old('nama_website', $setting->nama_website) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Slogan / Motto Sekolah</label>
                            <input type="text" name="slogan" class="form-control" value="{{ old('slogan', $setting->slogan) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Teks Footer</label>
                            <input type="text" name="footer_text" class="form-control" value="{{ old('footer_text', $setting->footer_text) }}">
                        </div>

                        <hr>
                        <h6 class="fw-bold small text-muted mb-3">Tautan Media Sosial</h6>
                        <div class="mb-2">
                            <input type="url" name="facebook" class="form-control form-control-sm" placeholder="URL Facebook (https://...)" value="{{ old('facebook', $setting->facebook) }}">
                        </div>
                        <div class="mb-2">
                            <input type="url" name="instagram" class="form-control form-control-sm" placeholder="URL Instagram (https://...)" value="{{ old('instagram', $setting->instagram) }}">
                        </div>
                        <div>
                            <input type="url" name="youtube" class="form-control form-control-sm" placeholder="URL YouTube (https://...)" value="{{ old('youtube', $setting->youtube) }}">
                        </div>
                    </div>
                </div>

                <!-- Kepala Sekolah & Struktur -->
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h6 class="fw-bold text-primary mb-0"><i class="bi bi-person-badge me-2"></i>Kepala Sekolah & Struktur</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Kepala Sekolah</label>
                            <input type="text" name="kepala_sekolah" class="form-control" value="{{ old('kepala_sekolah', $profil->kepala_sekolah) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Foto Kepala Sekolah</label>
                            @if($profil->foto_kepsek)
                                <div class="mb-2"><img src="{{ asset('storage/' . $profil->foto_kepsek) }}" height="80" class="rounded"></div>
                            @endif
                            <input type="file" name="foto_kepsek" class="form-control form-control-sm" accept="image/*">
                        </div>
                        <div>
                            <label class="form-label small fw-semibold">Bagan Struktur Organisasi (Gambar)</label>
                            @if($profil->gambar_struktur)
                                <div class="mb-2"><img src="{{ asset('storage/' . $profil->gambar_struktur) }}" height="80" class="rounded"></div>
                            @endif
                            <input type="file" name="gambar_struktur" class="form-control form-control-sm" accept="image/*">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profil Lengkap Sekolah -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h6 class="fw-bold text-primary mb-0"><i class="bi bi-bank me-2"></i>Data Profil & Kontak Sekolah</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Nama Sekolah</label>
                                <input type="text" name="nama_sekolah" class="form-control" value="{{ old('nama_sekolah', $profil->nama_sekolah) }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">NPSN</label>
                                <input type="text" name="npsn" class="form-control" value="{{ old('npsn', $profil->npsn) }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Akreditasi</label>
                                <input type="text" name="akreditasi" class="form-control" value="{{ old('akreditasi', $profil->akreditasi) }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Sambutan Kepala Sekolah</label>
                            <textarea name="sambutan_kepsek" rows="4" class="form-control">{{ old('sambutan_kepsek', $profil->sambutan_kepsek) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Sejarah Singkat Sekolah</label>
                            <textarea name="sejarah" rows="4" class="form-control">{{ old('sejarah', $profil->sejarah) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Visi Sekolah</label>
                            <textarea name="visi" rows="2" class="form-control">{{ old('visi', $profil->visi) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Misi Sekolah</label>
                            <textarea name="misi" rows="4" class="form-control">{{ old('misi', $profil->misi) }}</textarea>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Telepon Sekolah</label>
                                <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $profil->telepon) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Email Resmi</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', $profil->email) }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Alamat Lengkap</label>
                            <textarea name="alamat" rows="2" class="form-control">{{ old('alamat', $profil->alamat) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Link Embed Google Maps (URL src iframe)</label>
                            <textarea name="google_maps_embed" rows="2" class="form-control" placeholder="https://www.google.com/maps/embed?pb=...">{{ old('google_maps_embed', $profil->google_maps_embed) }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary px-4 rounded-pill fw-semibold">
                            <i class="bi bi-save me-1"></i> Simpan Semua Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection