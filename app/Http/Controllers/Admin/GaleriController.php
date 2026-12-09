<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class GaleriController extends Controller
{
    private function resolveTable(): string
    {
        if (Schema::hasTable('galeris')) {
            return 'galeris';
        }
        if (Schema::hasTable('galeri')) {
            return 'galeri';
        }
        return 'galeris';
    }

    public function index()
    {
        $table = $this->resolveTable();

        $galeris = class_exists(Galeri::class) && Schema::hasTable($table)
            ? Galeri::latest('id')->get()
            : collect();

        return view('admin.galeri.index', compact('galeris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => ['required', 'string', 'max:255'],
        ]);

        $table = $this->resolveTable();
        $data = [];

        $path = null;
        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('galeri', 'public');
        }

        $candidates = [
            'judul'      => $request->judul,
            'nama_kegiatan' => $request->judul,
            'keterangan' => $request->keterangan,
            'deskripsi'  => $request->keterangan,
            'gambar'     => $path ?? $request->gambar_url,
            'foto'       => $path ?? $request->gambar_url,
            'url'        => $path ?? $request->gambar_url,
            'tanggal'    => $request->tanggal ?: now()->toDateString(),
        ];

        foreach ($candidates as $col => $val) {
            if (Schema::hasColumn($table, $col)) {
                $data[$col] = $val;
            }
        }

        Galeri::create($data);

        return back()->with('success', 'Item galeri berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $item = Galeri::findOrFail($id);
        $item->delete();

        return back()->with('success', 'Item galeri berhasil dihapus.');
    }
}