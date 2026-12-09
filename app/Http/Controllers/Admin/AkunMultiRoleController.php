<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\OrangTua;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AkunMultiRoleController extends Controller
{
    public function index()
    {
        $users = User::with(['guru', 'siswa', 'orangTua.siswa'])->where('role', '!=', 'admin')->latest()->get();
        $gurus = Guru::orderBy('nama')->get();
        $siswas = Siswa::orderBy('nama')->get();

        return view('admin.multi-role.index', compact('users', 'gurus', 'siswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:guru,siswa,orang_tua',
            'guru_id'  => 'nullable|exists:gurus,id',
            'siswa_id' => 'nullable|exists:siswas,id',
            'hubungan' => 'nullable|in:Ayah,Ibu,Wali',
            'no_hp'    => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name'     => trim($request->name),
            'email'    => strtolower(trim($request->email)),
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        if ($request->role === 'guru' && $request->filled('guru_id')) {
            Guru::where('id', $request->guru_id)->update(['user_id' => $user->id]);
        }

        if ($request->role === 'siswa' && $request->filled('siswa_id')) {
            Siswa::where('id', $request->siswa_id)->update(['user_id' => $user->id]);
        }

        if ($request->role === 'orang_tua' && $request->filled('siswa_id')) {
            OrangTua::create([
                'user_id'   => $user->id,
                'siswa_id'  => $request->siswa_id,
                'nama_wali' => trim($request->name),
                'hubungan'  => $request->hubungan ?? 'Wali',
                'no_hp'     => $request->no_hp,
            ]);
        }

        return back()->with('success', 'Akun ' . $user->email . ' (' . $user->role . ') berhasil dibuat.');
    }

    public function destroy(User $user)
    {
        if ($user->role === 'admin') {
            return back()->with('error', 'Akun administrator utama tidak bisa dihapus dari sini.');
        }

        $user->delete();
        return back()->with('success', 'Akun pengguna berhasil dihapus.');
    }
}