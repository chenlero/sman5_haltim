<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }

        $setting = Setting::first();
        return view('auth.login', compact('setting'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials['email'] = strtolower(trim($credentials['email']));

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return $this->redirectByRole(Auth::user()->role)
                ->with('success', 'Selamat datang, ' . Auth::user()->name . '!');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }

        $setting = Setting::first();
        return view('auth.register', compact('setting'));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role'     => ['required', 'in:siswa,orang_tua'],
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Alamat email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email tersebut sudah terdaftar.',
            'password.required'  => 'Kata sandi wajib diisi.',
            'password.min'       => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'role.in'            => 'Peran pendaftaran mandiri hanya tersedia untuk Siswa atau Orang Tua.',
        ]);

        $emailBersih = strtolower(trim($validated['email']));
        $namaBersih  = trim($validated['name']);

        $user = User::create([
            'name'     => $namaBersih,
            'email'    => $emailBersih,
            'password' => Hash::make($validated['password']),
            'role'     => $validated['role'],
        ]);

        if ($validated['role'] === 'siswa' && Schema::hasTable('siswas')) {
            try {
                $siswaSudahAda = null;

                if (Schema::hasColumn('siswas', 'user_id')) {
                    $siswaSudahAda = Siswa::where('user_id', $user->id)->first();
                }

                if (!$siswaSudahAda && Schema::hasColumn('siswas', 'email')) {
                    $siswaSudahAda = Siswa::where('email', $emailBersih)->first();
                }

                if ($siswaSudahAda) {
                    if (Schema::hasColumn('siswas', 'user_id') && empty($siswaSudahAda->user_id)) {
                        $siswaSudahAda->update(['user_id' => $user->id]);
                    }
                } else {
                    $siswaData = [];

                    if (Schema::hasColumn('siswas', 'user_id')) {
                        $siswaData['user_id'] = $user->id;
                    }

                    if (Schema::hasColumn('siswas', 'nama')) {
                        $siswaData['nama'] = $namaBersih;
                    } elseif (Schema::hasColumn('siswas', 'name')) {
                        $siswaData['name'] = $namaBersih;
                    }

                    if (Schema::hasColumn('siswas', 'email')) {
                        $siswaData['email'] = $emailBersih;
                    }

                    if (Schema::hasColumn('siswas', 'jenis_kelamin')) {
                        $siswaData['jenis_kelamin'] = 'L';
                    }

                    if (Schema::hasColumn('siswas', 'status')) {
                        $siswaData['status'] = 'Aktif';
                    }

                    if (!empty($siswaData)) {
                        Siswa::create($siswaData);
                    }
                }
            } catch (\Throwable $e) {
                // Jika ada kolom wajib pada tabel siswas yang belum terisi saat daftar mandiri,
                // akun user tetap tersimpan agar bisa dilengkapi di panel Admin.
            }
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectByRole($user->role)
            ->with('success', 'Registrasi berhasil! Selamat datang, ' . $user->name . '.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar.');
    }

    private function redirectByRole(string $role)
    {
        return match ($role) {
            'admin'     => redirect()->route('admin.dashboard'),
            'guru'      => redirect()->route('guru.dashboard'),
            'siswa'     => redirect()->route('siswa.dashboard'),
            'orang_tua' => redirect()->route('ortu.dashboard'),
            default     => redirect()->route('home'),
        };
    }
}