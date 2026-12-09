<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FasilitasController extends Controller
{
    public function index()
    {
        $fasilitas = Fasilitas::orderBy('nama_fasilitas')->paginate(10);
        return view('admin.fasilitas.index', compact('fasilitas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_fasilitas' => 'required|string|max:255',
            'jumlah'         => 'required|integer|min:1',
            'kondisi'        => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'deskripsi'      => 'nullable|string',
            'foto'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('fasilitas', 'public');
        }

        Fasilitas::create($validated);

        return back()->with('success', 'Data fasilitas sekolah berhasil ditambahkan.');
    }

    public function update(Request $request, Fasilitas $fasilita)
    {
        $validated = $request->validate([
            'nama_fasilitas' => 'required|string|max:255',
            'jumlah'         => 'required|integer|min:1',
            'kondisi'        => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'deskripsi'      => 'nullable|string',
            'foto'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($fasilita->foto) Storage::disk('public')->delete($fasilita->foto);
            $validated['foto'] = $request->file('foto')->store('fasilitas', 'public');
        }

        $fasilita->update($validated);

        return back()->with('success', 'Data fasilitas sekolah berhasil diperbarui.');
    }

    public function destroy(Fasilitas $fasilita)
    {
        if ($fasilita->foto) Storage::disk('public')->delete($fasilita->foto);
        $fasilita->delete();

        return back()->with('success', 'Data fasilitas sekolah berhasil dihapus.');
    }
}