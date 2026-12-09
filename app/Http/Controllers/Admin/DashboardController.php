<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\Galeri;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Pengumuman;
use App\Models\Setting;
use App\Models\Siswa;
use App\Models\TahunAjaran;

class DashboardController extends Controller
{
    public function index()
    {
        $setting = Setting::first();$tahunAktif = TahunAjaran::where('is_aktif', true)->first();

        $stats = [
            'total_guru'       => Guru::where('kategori', 'Guru')->count(),
            'total_tendik'     => Guru::where('kategori', 'Tenaga Kependidikan')->count(),
            'total_siswa'      => Siswa::where('status', 'Aktif')->count(),
            'total_kelas'      => Kelas::count(),
            'total_mapel'      => MataPelajaran::count(),
            'total_berita'     => Berita::count(),
            'total_pengumuman' => Pengumuman::count(),
            'total_agenda'     => Agenda::count(),
            'total_galeri'     => Galeri::count(),
            'total_fasilitas'  => Fasilitas::count(),
        ];

        $beritaTerbaru = Berita::latest()->take(5)->get();$agendaTerdekat = Agenda::orderBy('tanggal_mulai', 'asc')->take(5)->get();

        return view('admin.dashboard', compact(
            'setting',
            'tahunAktif',
            'stats',
            'beritaTerbaru',
            'agendaTerdekat'
        ));
    }
}