<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Jadwal;
use App\Models\Materi;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    private function findSiswa($user)
    {
        if (!$user || !Schema::hasTable('siswas')) {
            return null;
        }

        if (Schema::hasColumn('siswas', 'user_id')) {
            $siswa = Siswa::where('user_id', $user->id)->first();
            if ($siswa) {
                return $siswa;
            }
        }

        if (Schema::hasColumn('siswas', 'email') && !empty($user->email)) {
            return Siswa::where('email', $user->email)->first();
        }

        return null;
    }

    public function index()
    {
        $user = Auth::user();
        $siswa = $this->findSiswa($user);
        $kelasId = $siswa?->kelas_id ?? null;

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

        $pengumpulanByTugas = collect();
        if (Schema::hasTable('pengumpulan_tugas')) {
            $pq = DB::table('pengumpulan_tugas');
            if ($siswa && Schema::hasColumn('pengumpulan_tugas', 'siswa_id')) {
                $pq->where('siswa_id', $siswa->id);
            } elseif (Schema::hasColumn('pengumpulan_tugas', 'user_id')) {
                $pq->where('user_id', $user->id);
            }
            $pengumpulanByTugas = $pq->get()->keyBy('tugas_id');
        }

        $absensis = collect();
        if ($siswa && Schema::hasTable('absensis') && Schema::hasColumn('absensis', 'siswa_id')) {
            $absensis = Absensi::where('siswa_id', $siswa->id)->latest('id')->get();
        }

        $nilais = collect();
        if ($siswa && Schema::hasTable('nilais') && Schema::hasColumn('nilais', 'siswa_id')) {
            $nilais = Nilai::where('siswa_id', $siswa->id)->latest('id')->get();
        }

        return view('siswa.dashboard', compact(
            'user',
            'siswa',
            'jadwals',
            'materis',
            'tugasList',
            'pengumpulanByTugas',
            'absensis',
            'nilais'
        ));
    }

    public function kumpulkanTugas(Request $request, $tugasId)
    {
        if (!Schema::hasTable('pengumpulan_tugas')) {
            return back()->with('error', 'Tabel pengumpulan_tugas belum tersedia. Jalankan php artisan migrate terlebih dahulu.');
        }

        $request->validate([
            'catatan_jawaban' => ['nullable', 'string', 'max:2000'],
            'link_atau_file'  => ['nullable', 'string', 'max:255'],
            'file_jawaban'    => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,jpg,jpeg,png,zip', 'max:10240'],
        ]);

        $user = Auth::user();
        $siswa = $this->findSiswa($user);

        $linkOrFile = trim((string) ($request->input('link_atau_file') ?? ''));
        if ($request->hasFile('file_jawaban')) {
            $linkOrFile = $request->file('file_jawaban')->store('tugas-siswa', 'public');
        }

        $catatan = trim((string) ($request->input('catatan_jawaban') ?? ''));
        if ($catatan === '' && $linkOrFile === '') {
            $catatan = 'Siswa menyatakan sudah mengumpulkan tugas.';
        }

        $now = now();
        $lookup = ['tugas_id' => (int) $tugasId];
        if ($siswa && Schema::hasColumn('pengumpulan_tugas', 'siswa_id')) {
            $lookup['siswa_id'] = (int) $siswa->id;
        } elseif (Schema::hasColumn('pengumpulan_tugas', 'user_id')) {
            $lookup['user_id'] = (int) $user->id;
        }

        $values = [
            'tugas_id'         => (int) $tugasId,
            'siswa_id'         => $siswa?->id,
            'user_id'          => $user->id,
            'catatan_jawaban'  => $catatan,
            'link_atau_file'   => $linkOrFile !== '' ? $linkOrFile : null,
            'status'           => 'Dikumpulkan',
            'dikumpulkan_pada' => $now,
            'updated_at'       => $now,
        ];

        $filteredValues = [];
        foreach ($values as $col => $val) {
            if (Schema::hasColumn('pengumpulan_tugas', $col)) {
                $filteredValues[$col] = $val;
            }
        }

        $existing = DB::table('pengumpulan_tugas')->where($lookup)->first();
        if ($existing) {
            DB::table('pengumpulan_tugas')->where('id', $existing->id)->update($filteredValues);
        } else {
            if (Schema::hasColumn('pengumpulan_tugas', 'created_at')) {
                $filteredValues['created_at'] = $now;
            }
            DB::table('pengumpulan_tugas')->insert($filteredValues);
        }

        return back()->with('success', 'Tugas berhasil ditandai sudah dikumpulkan. Guru dapat melihat status pengumpulan Anda.');
    }
}