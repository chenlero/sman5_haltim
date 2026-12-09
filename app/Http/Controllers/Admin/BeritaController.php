<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class BeritaController extends Controller
{
    public function index()
    {
        $beritas = Schema::hasTable('beritas')
            ? Berita::latest('id')->get()
            : (Schema::hasTable('berita') ? Berita::latest('id')->get() : collect());

        return view('admin.berita.index', compact('beritas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => ['required', 'string', 'max:255'],
        ]);

        $table = Schema::hasTable('beritas') ? 'beritas' : 'berita';
        $data = [];

        $candidates = [
            'judul'       => $request->judul,
            'isi'         => $request->isi,
            'konten'      => $request->isi,
            'deskripsi'   => $request->isi,
            'tanggal'     => $request->tanggal ?: now()->toDateString(),
            'tgl_publish' => $request->tanggal ?: now()->toDateString(),
            'status'      => $request->status ?? 'Publish',
        ];

        foreach ($candidates as $col => $val) {
            if (Schema::hasColumn($table, $col)) {
                $data[$col] = $val;
            }
        }

        Berita::create($data);

        return back()->with('success', 'Berita berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);
        $berita->delete();

        return back()->with('success', 'Berita berhasil dihapus.');
    }
}