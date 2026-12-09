<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Jadwal;
use App\Models\Materi;
use App\Models\Nilai;
use App\Models\OrangTua;
use App\Models\Siswa;
use App\Models\Tugas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $anak = null;

        if (Schema::hasTable('siswas')) {
            if (Schema::hasTable('orang_tuas')) {
                $ortuQuery = OrangTua::query();
                $hasCondition = false;

                if (Schema::hasColumn('orang_tuas', 'user_id')) {
                    $ortuQuery->where('user_id', $user->id);
                    $hasCondition = true;
                }

                if (Schema::hasColumn('orang_tuas', 'email') && !empty($user->email)) {
                    if ($hasCondition) {
                        $ortuQuery->orWhere('email', $user->email);
                    } else {
                        $ortuQuery->where('email', $user->email);
                        $hasCondition = true;
                    }
                }

                $ortu = $hasCondition ? $ortuQuery->first() : null;

                if ($ortu && Schema::hasColumn('orang_tuas', 'siswa_id') && !empty($ortu->siswa_id)) {
                    $anak = Siswa::find($ortu->siswa_id);
                } elseif ($ortu && Schema::hasColumn('siswas', 'orang_tua_id')) {
                    $anak = Siswa::where('orang_tua_id', $ortu->id)->first();
                }
            }

            if (!$anak && Schema::hasColumn('siswas', 'email_orang_tua') && !empty($user->email)) {
                $anak = Siswa::where('email_orang_tua', $user->email)->first();
            }
        }

        $kelasId = $anak?->kelas_id ?? null;

        $jadwals = collect();
        if (Schema::hasTable('jadwals')) {
            $q = Jadwal::query();
            if ($kelasId && Schema::hasColumn('jadwals', 'kelas_id')) {
                $q->where('kelas_id', $kelasId);
            }
            $jadwals = $q->latest('id')->get();
        }

        $materis = collect();
        if (Schema::hasTable('materis')) {
            $q = Materi::query();
            if ($kelasId && Schema::hasColumn('materis', 'kelas_id')) {
                $q->where(fn($sub) => $sub->where('kelas_id', $kelasId)->orWhereNull('kelas_id'));
            }
            $materis = $q->latest('id')->get();
        }

        $tugasList = collect();
        if (Schema::hasTable('tugas')) {
            $q = Tugas::query();
            if ($kelasId && Schema::hasColumn('tugas', 'kelas_id')) {
                $q->where(fn($sub) => $sub->where('kelas_id', $kelasId)->orWhereNull('kelas_id'));
            }
            $tugasList = $q->latest('id')->get();
        }

        $absensis = collect();
        if ($anak && Schema::hasTable('absensis') && Schema::hasColumn('absensis', 'siswa_id')) {
            $absensis = Absensi::where('siswa_id', $anak->id)->latest('id')->get();
        }

        $nilais = collect();
        if ($anak && Schema::hasTable('nilais') && Schema::hasColumn('nilais', 'siswa_id')) {
            $nilais = Nilai::where('siswa_id', $anak->id)->latest('id')->get();
        }

        return view('ortu.dashboard', compact(
            'user',
            'anak',
            'jadwals',
            'materis',
            'tugasList',
            'absensis',
            'nilais'
        ));
    }
}