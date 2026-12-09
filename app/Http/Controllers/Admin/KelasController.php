<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with(['waliKelas', 'tahunAjaran'])->withCount('siswas')->orderBy('tingkat')->orderBy('nama_kelas')->get();
        $gurus = Guru::where('kategori', 'Guru')->orderBy('nama')->get();
        $tahunAjarans = TahunAjaran::orderBy('tahun', 'desc')->get();

        return view('admin.kelas.index', compact('kelas', 'gurus', 'tahunAjarans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas'      => 'required|string|max:50',
            'tingkat'         => 'required|in:X,XI,XII',
            'jurusan'         => 'nullable|string|max:50',
            'guru_id'         => 'nullable|exists:gurus,id',
            'tahun_ajaran_id' => 'nullable|exists:tahun_ajarans,id',
        ]);

        Kelas::create($validated);

        return back()->with('success', 'Data kelas berhasil ditambahkan.');
    }

    public function update(Request $request, Kelas $kela)
    {
        $validated = $request->validate([
            'nama_kelas'      => 'required|string|max:50',
            'tingkat'         => 'required|in:X,XI,XII',
            'jurusan'         => 'nullable|string|max:50',
            'guru_id'         => 'nullable|exists:gurus,id',
            'tahun_ajaran_id' => 'nullable|exists:tahun_ajarans,id',
        ]);

        $kela->update($validated);

        return back()->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(Kelas $kela)
    {
        $kela->delete();
        return back()->with('success', 'Data kelas berhasil dihapus.');
    }
}