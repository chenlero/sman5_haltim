<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Berita;
use App\Models\Fasilitas;
use App\Models\Galeri;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Pengumuman;
use App\Models\Profile;
use App\Models\Setting;
use App\Models\Siswa;

class HomeController extends Controller
{
    public function index()
    {
        $profil = Profile::first();
        $setting = Setting::first();

        $statistik = [
            'guru'   => Guru::where('kategori', 'Guru')->count(),
            'tendik' => Guru::where('kategori', 'Tenaga Kependidikan')->count(),
            'siswa'  => Siswa::where('status', 'Aktif')->count(),
            'kelas'  => Kelas::count(),
        ];

        $beritaTerbaru = Berita::where('status', 'Publish')->latest()->take(3)->get();
        $pengumumanTerbaru = Pengumuman::orderBy('tanggal_publish', 'desc')->take(4)->get();
        $agendaTerdekat = Agenda::orderBy('tanggal_mulai', 'asc')->take(4)->get();
        $galeriTerbaru = Galeri::latest()->take(6)->get();
        $fasilitasUnggulan = Fasilitas::take(4)->get();

        return view('frontend.home', compact(
            'profil', 'setting', 'statistik', 'beritaTerbaru',
            'pengumumanTerbaru', 'agendaTerdekat', 'galeriTerbaru', 'fasilitasUnggulan'
        ));
    }
}
