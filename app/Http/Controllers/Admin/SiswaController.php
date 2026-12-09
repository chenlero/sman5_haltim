<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class SiswaController extends Controller
{
    public function index()
    {
        $siswas = Schema::hasTable('siswas')
            ? Siswa::latest('id')->paginate(15)
            : collect();

        $kelasList = Schema::hasTable('kelas')
            ? (Schema::hasColumn('kelas', 'nama_kelas') ? Kelas::orderBy('nama_kelas')->get() : Kelas::all())
            : collect();

        return view('admin.siswa.index', compact('siswas', 'kelasList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nisn'     => ['nullable', 'string', 'max:30'],
            'nis'      => ['nullable', 'string', 'max:30'],
            'nama'     => ['required', 'string', 'max:255'],
            'kelas_id' => ['nullable', 'exists:kelas,id'],
            'status'   => ['nullable', 'string', 'max:30'],
        ]);

        $filtered = [];
        foreach ($validated as $col => $val) {
            if (Schema::hasColumn('siswas', $col)) {
                $filtered[$col] = $val;
            }
        }

        Siswa::create($filtered);

        return back()->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function update(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'nisn'     => ['nullable', 'string', 'max:30'],
            'nis'      => ['nullable', 'string', 'max:30'],
            'nama'     => ['required', 'string', 'max:255'],
            'kelas_id' => ['nullable', 'exists:kelas,id'],
            'status'   => ['nullable', 'string', 'max:30'],
        ]);

        $filtered = [];
        foreach ($validated as $col => $val) {
            if (Schema::hasColumn('siswas', $col)) {
                $filtered[$col] = $val;
            }
        }

        $siswa->update($filtered);

        return back()->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return back()->with('success', 'Data siswa berhasil dihapus.');
    }
}