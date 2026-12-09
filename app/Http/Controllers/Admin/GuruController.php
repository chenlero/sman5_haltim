<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class GuruController extends Controller
{
    public function index()
    {
        $gurus = Schema::hasTable('gurus')
            ? (Schema::hasColumn('gurus', 'nama') ? Guru::orderBy('nama')->get() : Guru::latest('id')->get())
            : collect();

        $mapelList = Schema::hasTable('mata_pelajarans')
            ? (Schema::hasColumn('mata_pelajarans', 'nama_mapel') ? MataPelajaran::orderBy('nama_mapel')->get() : MataPelajaran::all())
            : collect();

        return view('admin.guru.index', compact('gurus', 'mapelList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
        ]);

        $data = [];
        $candidates = [
            'nama'              => $request->nama,
            'nama_guru'         => $request->nama,
            'nip'               => $request->nip,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'email'             => $request->email,
            'no_hp'             => $request->no_hp,
        ];

        foreach ($candidates as $col => $val) {
            if (Schema::hasColumn('gurus', $col)) {
                $data[$col] = $val;
            }
        }

        Guru::create($data);

        return back()->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);
        $guru->delete();

        return back()->with('success', 'Data guru berhasil dihapus.');
    }
}