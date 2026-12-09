<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class MataPelajaranController extends Controller
{
    public function index()
    {
        $mapels = Schema::hasTable('mata_pelajarans')
            ? (Schema::hasColumn('mata_pelajarans', 'nama_mapel')
                ? MataPelajaran::orderBy('nama_mapel')->get()
                : MataPelajaran::latest('id')->get())
            : collect();

        return view('admin.mapel.index', compact('mapels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_mapel' => ['required', 'string', 'max:255'],
        ]);

        $data = [];
        $candidates = [
            'nama_mapel' => $request->nama_mapel,
            'nama'       => $request->nama_mapel,
            'kode_mapel' => $request->kode_mapel,
            'kode'       => $request->kode_mapel,
            'keterangan' => $request->keterangan,
        ];

        foreach ($candidates as $col => $val) {
            if (Schema::hasColumn('mata_pelajarans', $col)) {
                $data[$col] = $val;
            }
        }

        MataPelajaran::create($data);

        return back()->with('success', 'Data mata pelajaran berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $mapel = MataPelajaran::findOrFail($id);
        $mapel->delete();

        return back()->with('success', 'Data mata pelajaran berhasil dihapus.');
    }
}