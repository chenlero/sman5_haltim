<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\KontakController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileSekolahController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TahunAjaranController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\GuruController as AdminGuruController;
use App\Http\Controllers\Admin\SiswaController as AdminSiswaController;
use App\Http\Controllers\Admin\MataPelajaranController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\PengumumanController as AdminPengumumanController;
use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController;
use App\Http\Controllers\Admin\FasilitasController;
use App\Http\Controllers\Admin\AkunMultiRoleController;

// Portal Role Controllers
use App\Http\Controllers\Guru\DashboardController as GuruPortalController;
use App\Http\Controllers\Siswa\DashboardController as SiswaPortalController;
use App\Http\Controllers\OrangTua\DashboardController as OrtuPortalController;

// ==================== AUTENTIKASI MULTI-ROLE ====================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==================== SEMUA HALAMAN WAJIB LOGIN DULU ====================
Route::middleware('auth')->group(function () {

    // Halaman Pengunjung (Frontend)
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
    Route::get('/guru', [GuruController::class, 'index'])->name('guru');
    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa');
    Route::get('/akademik', [SiswaController::class, 'akademik'])->name('akademik');
    Route::get('/berita', [BeritaController::class, 'index'])->name('berita');
    Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.detail');
    Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman');
    Route::get('/agenda', [PengumumanController::class, 'agenda'])->name('agenda');
    Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri');
    Route::get('/fasilitas', [GaleriController::class, 'fasilitas'])->name('fasilitas');
    Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');

    // Dashboard Admin (Role Admin)
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Profil & Logo Sekolah
        Route::get('/profil', [ProfileSekolahController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [ProfileSekolahController::class, 'update'])->name('profil.update');

        // Akun Administrator & Akun Multi-Role (Guru/Siswa/Ortu)
        Route::get('/akun', [UserController::class, 'edit'])->name('akun.edit');
        Route::put('/akun', [UserController::class, 'update'])->name('akun.update');

        Route::get('/akun-multi-role', [AkunMultiRoleController::class, 'index'])->name('multi-role.index');
        Route::post('/akun-multi-role', [AkunMultiRoleController::class, 'store'])->name('multi-role.store');
        Route::delete('/akun-multi-role/{user}', [AkunMultiRoleController::class, 'destroy'])->name('multi-role.destroy');

        // CRUD Data Akademik & Warga Sekolah
        Route::resource('tahun-ajaran', TahunAjaranController::class)->except(['create', 'show', 'edit']);
        Route::resource('kelas', KelasController::class)->except(['create', 'show', 'edit']);
        Route::resource('guru', AdminGuruController::class)->except(['create', 'show', 'edit']);
        Route::resource('siswa', AdminSiswaController::class)->except(['create', 'show', 'edit']);
        Route::resource('mapel', MataPelajaranController::class)->except(['create', 'show', 'edit']);

        // CRUD Publikasi & Sarana Sekolah
        Route::resource('berita', AdminBeritaController::class)->except(['create', 'show', 'edit']);
        Route::resource('pengumuman', AdminPengumumanController::class)->except(['create', 'show', 'edit']);
        Route::resource('agenda', AgendaController::class)->except(['create', 'show', 'edit']);
        Route::resource('galeri', AdminGaleriController::class)->except(['create', 'show', 'edit']);
        Route::resource('fasilitas', FasilitasController::class)->except(['create', 'show', 'edit']);
    });

    // Portal Guru
    Route::middleware('role:guru')->prefix('guru')->name('guru.')->group(function () {
        Route::get('/dashboard', [GuruPortalController::class, 'index'])->name('dashboard');
        Route::post('/nilai', [GuruPortalController::class, 'storeNilai'])->name('nilai.store');
        Route::post('/absensi', [GuruPortalController::class, 'storeAbsensi'])->name('absensi.store');
        Route::post('/materi', [GuruPortalController::class, 'storeMateri'])->name('materi.store');
        Route::post('/tugas', [GuruPortalController::class, 'storeTugas'])->name('tugas.store');
    });

    // Portal Siswa
    Route::middleware('role:siswa')->prefix('siswa')->name('siswa.')->group(function () {
        Route::get('/dashboard', [SiswaPortalController::class, 'index'])->name('dashboard');
        Route::post('/tugas/{tugasId}/kumpulkan', [SiswaPortalController::class, 'kumpulkanTugas'])->name('tugas.kumpulkan');
    });

    // Portal Orang Tua
    Route::middleware('role:orang_tua')->prefix('ortu')->name('ortu.')->group(function () {
        Route::get('/dashboard', [OrtuPortalController::class, 'index'])->name('dashboard');
    });
});