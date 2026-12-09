<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $kelasId = $request->query('kelas_id');
        $search = $request->query('search');

        $tahunAktif = TahunAjaran::where('is_aktif', true)->first();
        $daftarKelas = Kelas::with('waliKelas')->withCount('siswas')->orderBy('tingkat')->orderBy('nama_kelas')->get();

        $siswas = Siswa::with('kelas')
            ->where('status', 'Aktif')
            ->when($kelasId, fn($q) => $q->where('kelas_id', $kelasId))
            ->when($search, fn($q) => $q->where('nama', 'like', "%{$search}%")->orWhere('nisn', 'like', "%{$search}%"))
            ->orderBy('nama')
            ->paginate(20)
            ->withQueryString();

        return view('frontend.siswa', compact('tahunAktif', 'daftarKelas', 'siswas', 'kelasId', 'search'));
    }

    public function akademik()
    {
        $tahunAktif = TahunAjaran::where('is_aktif', true)->first();
        $mapels = MataPelajaran::with('guru')->orderBy('kelompok')->orderBy('nama_mapel')->get();

        return view('frontend.akademik', compact('tahunAktif', 'mapels'));
    }
}
