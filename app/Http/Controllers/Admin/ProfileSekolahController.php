<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileSekolahController extends Controller
{
    public function edit()
    {
        $profil = Profile::firstOrCreate(['id' => 1], ['nama_sekolah' => 'SMA Negeri 5 Halmahera Timur']);
        $setting = Setting::firstOrCreate(['id' => 1], ['nama_website' => 'SMA Negeri 5 Halmahera Timur']);

        return view('admin.profil.edit', compact('profil', 'setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_sekolah'      => 'required|string|max:255',
            'npsn'              => 'nullable|string|max:20',
            'akreditasi'        => 'nullable|string|max:10',
            'kepala_sekolah'    => 'nullable|string|max:255',
            'foto_kepsek'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'sambutan_kepsek'   => 'nullable|string',
            'sejarah'           => 'nullable|string',
            'visi'              => 'nullable|string',
            'misi'              => 'nullable|string',
            'gambar_struktur'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'alamat'            => 'nullable|string',
            'telepon'           => 'nullable|string|max:30',
            'email'             => 'nullable|email|max:255',
            'google_maps_embed' => 'nullable|string',
            'nama_website'      => 'required|string|max:255',
            'slogan'            => 'nullable|string|max:255',
            'logo'              => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'favicon'           => 'nullable|image|mimes:jpg,jpeg,png,ico|max:1024',
            'facebook'          => 'nullable|url|max:255',
            'instagram'         => 'nullable|url|max:255',
            'youtube'           => 'nullable|url|max:255',
            'footer_text'       => 'nullable|string',
        ]);

        $profil = Profile::firstOrCreate(['id' => 1]);
        $setting = Setting::firstOrCreate(['id' => 1]);

        $dataProfil = $request->only([
            'nama_sekolah', 'npsn', 'akreditasi', 'kepala_sekolah',
            'sambutan_kepsek', 'sejarah', 'visi', 'misi',
            'alamat', 'telepon', 'email', 'google_maps_embed'
        ]);

        if ($request->hasFile('foto_kepsek')) {
            if ($profil->foto_kepsek) Storage::disk('public')->delete($profil->foto_kepsek);
            $dataProfil['foto_kepsek'] = $request->file('foto_kepsek')->store('profil', 'public');
        }

        if ($request->hasFile('gambar_struktur')) {
            if ($profil->gambar_struktur) Storage::disk('public')->delete($profil->gambar_struktur);
            $dataProfil['gambar_struktur'] = $request->file('gambar_struktur')->store('profil', 'public');
        }

        $profil->update($dataProfil);

        $dataSetting = $request->only([
            'nama_website', 'slogan', 'facebook', 'instagram', 'youtube', 'footer_text'
        ]);

        if ($request->hasFile('logo')) {
            if ($setting->logo) Storage::disk('public')->delete($setting->logo);
            $dataSetting['logo'] = $request->file('logo')->store('setting', 'public');
        }

        if ($request->hasFile('favicon')) {
            if ($setting->favicon) Storage::disk('public')->delete($setting->favicon);
            $dataSetting['favicon'] = $request->file('favicon')->store('setting', 'public');
        }

        $setting->update($dataSetting);

        return back()->with('success', 'Profil sekolah dan pengaturan logo berhasil diperbarui.');
    }
}
