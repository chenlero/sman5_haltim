<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    public function index()
    {
        $mapels = MataPelajaran::with('guru')->orderBy('kelompok')->orderBy('nama_mapel')->get();
        $gurus = Guru::where('kategori', 'Guru')->orderBy('nama')->get();

        return view('admin.mapel.index', compact('mapels', 'gurus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_mapel' => 'required|string|max:20|unique:mata_pelajarans,kode_mapel',
            'nama_mapel' => 'required|string|max:255',
            'kelompok'   => 'required|in:Umum,Peminatan,Muatan Lokal',
            'kkm'        => 'required|integer|min:0|max:100',
            'guru_id'    => 'nullable|exists:gurus,id',
        ]);

        MataPelajaran::create($validated);

        return back()->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function update(Request $request, MataPelajaran $mapel)
    {
        $validated = $request->validate([
            'kode_mapel' => 'required|string|max:20|unique:mata_pelajarans,kode_mapel,' . $mapel->id,
            'nama_mapel' => 'required|string|max:255',
            'kelompok'   => 'required|in:Umum,Peminatan,Muatan Lokal',
            'kkm'        => 'required|integer|min:0|max:100',
            'guru_id'    => 'nullable|exists:gurus,id',
        ]);

        $mapel->update($validated);

        return back()->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(MataPelajaran $mapel)
    {
        $mapel->delete();
        return back()->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}