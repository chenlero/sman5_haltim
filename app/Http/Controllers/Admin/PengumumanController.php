<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PengumumanController extends Controller
{
    public function index()
    {
        $pengumumans = Schema::hasTable('pengumumen')
            ? Pengumuman::latest('id')->get()
            : (Schema::hasTable('pengumuman') ? Pengumuman::latest('id')->get() : collect());

        return view('admin.pengumuman.index', compact('pengumumans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => ['required', 'string', 'max:255'],
        ]);

        $table = Schema::hasTable('pengumumen') ? 'pengumumen' : 'pengumuman';
        $data = [];

        $candidates = [
            'judul'       => $request->judul,
            'isi'         => $request->isi,
            'konten'      => $request->isi,
            'deskripsi'   => $request->isi,
            'tanggal'     => $request->tanggal ?: now()->toDateString(),
            'tgl_publish' => $request->tanggal ?: now()->toDateString(),
            'status'      => $request->status ?? 'Aktif',
        ];

        foreach ($candidates as $col => $val) {
            if (Schema::hasColumn($table, $col)) {
                $data[$col] = $val;
            }
        }

        Pengumuman::create($data);

        return back()->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $pengumuman = Pengumuman::findOrFail($id);
        $pengumuman->delete();

        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }
}