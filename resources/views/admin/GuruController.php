<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $kategori = $request->query('kategori');

        $gurus = Guru::when($search, fn($q) => $q->where('nama', 'like', "%{$search}%")->orWhere('nip', 'like', "%{$search}%"))
            ->when($kategori, fn($q) => $q->where('kategori', $kategori))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.guru.index', compact('gurus', 'search', 'kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip'                   => 'nullable|string|max:30|unique:gurus,nip',
            'nama'                  => 'required|string|max:255',
            'jenis_kelamin'         => 'required|in:L,P',
            'kategori'              => 'required|in:Guru,Tenaga Kependidikan',
            'jabatan'               => 'nullable|string|max:255',
            'pendidikan_terakhir'   => 'nullable|string|max:50',
            'no_hp'                 => 'nullable|string|max:20',
            'foto'                  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('guru', 'public');
        }

        Guru::create($validated);

        return back()->with('success', 'Data guru/tenaga kependidikan berhasil ditambahkan.');
    }

    public function update(Request $request, Guru $guru)
    {
        $validated = $request->validate([
            'nip'                   => 'nullable|string|max:30|unique:gurus,nip,' . $guru->id,
            'nama'                  => 'required|string|max:255',
            'jenis_kelamin'         => 'required|in:L,P',
            'kategori'              => 'required|in:Guru,Tenaga Kependidikan',
            'jabatan'               => 'nullable|string|max:255',
            'pendidikan_terakhir'   => 'nullable|string|max:50',
            'no_hp'                 => 'nullable|string|max:20',
            'foto'                  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($guru->foto) Storage::disk('public')->delete($guru->foto);
            $validated['foto'] = $request->file('foto')->store('guru', 'public');
        }

        $guru->update($validated);

        return back()->with('success', 'Data guru/tenaga kependidikan berhasil diperbarui.');
    }

    public function destroy(Guru $guru)
    {
        if ($guru->foto) Storage::disk('public')->delete($guru->foto);
        $guru->delete();

        return back()->with('success', 'Data guru/tenaga kependidikan berhasil dihapus.');
    }
}