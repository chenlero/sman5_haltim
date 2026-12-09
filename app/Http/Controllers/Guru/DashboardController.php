<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\MataPelajaran;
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
    private function resolveGuruId($user): int
    {
        if (!$user || !Schema::hasTable('gurus')) {
            return 0;
        }

        if (Schema::hasColumn('gurus', 'user_id')) {
            $byUser = DB::table('gurus')->where('user_id', $user->id)->first();
            if ($byUser) {
                return (int) $byUser->id;
            }
        }

        if (Schema::hasColumn('gurus', 'email') && !empty($user->email)) {
            $byEmail = DB::table('gurus')->where('email', $user->email)->first();
            if ($byEmail) {
                if (Schema::hasColumn('gurus', 'user_id')) {
                    DB::table('gurus')->where('id', $byEmail->id)->update(['user_id' => $user->id]);
                }
                return (int) $byEmail->id;
            }
        }

        $anyGuru = DB::table('gurus')->orderBy('id')->first();
        if ($anyGuru) {
            if (Schema::hasColumn('gurus', 'user_id') && is_null($anyGuru->user_id)) {
                DB::table('gurus')->where('id', $anyGuru->id)->update(['user_id' => $user->id]);
            }
            return (int) $anyGuru->id;
        }

        $columns = Schema::getColumnListing('gurus');
        $row = [];
        foreach ($columns as $col) {
            if (in_array($col, ['id', 'created_at', 'updated_at'])) {
                continue;
            }
            if ($col === 'user_id') {
                $row[$col] = $user->id;
            } elseif (in_array($col, ['nama', 'nama_guru', 'name'])) {
                $row[$col] = $user->name ?: 'Guru SMAN 5 Haltim';
            } elseif ($col === 'nip') {
                $row[$col] = 'NIP-' . $user->id;
            } elseif ($col === 'email') {
                $row[$col] = $user->email ?: ('guru' . $user->id . '@sman5haltim.sch.id');
            } elseif ($col === 'jenis_kelamin') {
                $row[$col] = 'L';
            } elseif ($col === 'kategori') {
                $row[$col] = 'Guru';
            } elseif ($col === 'status') {
                $row[$col] = 'Aktif';
            }
        }

        if (!empty($row)) {
            if (Schema::hasColumn('gurus', 'created_at')) {
                $row['created_at'] = now();
            }
            if (Schema::hasColumn('gurus', 'updated_at')) {
                $row['updated_at'] = now();
            }
            return (int) DB::table('gurus')->insertGetId($row);
        }

        return 0;
    }

    public function index()
    {
        $user = Auth::user();
        $guruId = $this->resolveGuruId($user);
        $guru = $guruId > 0 ? Guru::find($guruId) : null;

        $kelasList = Schema::hasTable('kelas')
            ? (Schema::hasColumn('kelas', 'nama_kelas') ? Kelas::orderBy('nama_kelas')->get() : Kelas::all())
            : collect();

        $mapelList = Schema::hasTable('mata_pelajarans')
            ? (Schema::hasColumn('mata_pelajarans', 'nama_mapel') ? MataPelajaran::orderBy('nama_mapel')->get() : MataPelajaran::all())
            : collect();

        $siswaAktif = Schema::hasTable('siswas')
            ? (Schema::hasColumn('siswas', 'nama') ? Siswa::orderBy('nama')->get() : Siswa::all())
            : collect();

        $jadwals = Schema::hasTable('jadwals') ? Jadwal::latest('id')->get() : collect();
        $materis = Schema::hasTable('materis') ? Materi::latest('id')->get() : collect();
        $tugasList = Schema::hasTable('tugas') ? Tugas::latest('id')->get() : collect();
        $absensis = Schema::hasTable('absensis') ? Absensi::latest('id')->take(20)->get() : collect();
        $nilais = Schema::hasTable('nilais') ? Nilai::latest('id')->take(20)->get() : collect();

        $tugasJudulMap = $tugasList->pluck('judul', 'id');
        $siswaNamaMap = $siswaAktif->pluck('nama', 'id');
        $userNamaMap = Schema::hasTable('users')
            ? DB::table('users')->pluck('name', 'id')
            : collect();

        $pengumpulanTugas = Schema::hasTable('pengumpulan_tugas')
            ? DB::table('pengumpulan_tugas')->latest('id')->take(30)->get()
            : collect();

        return view('guru.dashboard', compact(
            'user',
            'guru',
            'kelasList',
            'mapelList',
            'siswaAktif',
            'jadwals',
            'materis',
            'tugasList',
            'absensis',
            'nilais',
            'tugasJudulMap',
            'siswaNamaMap',
            'userNamaMap',
            'pengumpulanTugas'
        ));
    }

    public function storeTugas(Request $request)
    {
        $validated = $request->validate([
            'judul'             => ['required', 'string', 'max:255'],
            'kelas_id'          => ['nullable', 'exists:kelas,id'],
            'mata_pelajaran_id' => ['nullable', 'exists:mata_pelajarans,id'],
            'instruksi'         => ['nullable', 'string'],
            'batas_waktu'       => ['nullable', 'date'],
        ]);

        $guruId = $this->resolveGuruId(Auth::user());
        if ($guruId <= 0) {
            return back()->with('error', 'Data guru tidak ditemukan atau gagal dibuat di tabel gurus.');
        }

        $mapelId = !empty($validated['mata_pelajaran_id'])
            ? (int) $validated['mata_pelajaran_id']
            : (int) (Schema::hasTable('mata_pelajarans') ? (DB::table('mata_pelajarans')->orderBy('id')->value('id') ?? 0) : 0);

        if (Schema::hasColumn('tugas', 'mata_pelajaran_id') && $mapelId <= 0) {
            return back()->with('error', 'Pilih mata pelajaran terlebih dahulu atau tambahkan minimal 1 data mata pelajaran.');
        }

        $kelasId = !empty($validated['kelas_id'])
            ? (int) $validated['kelas_id']
            : (int) (Schema::hasTable('kelas') ? (DB::table('kelas')->orderBy('id')->value('id') ?? 0) : 0);

        $rawInstruksi = $request->input('instruksi', $validated['instruksi'] ?? '');
        $instruksi = trim((string) ($rawInstruksi ?? ''));
        if ($instruksi === '') {
            $instruksi = 'Kerjakan tugas sesuai judul yang diberikan.';
        }

        $now = now();
        $insertData = [
            'guru_id'           => $guruId,
            'kelas_id'          => $kelasId > 0 ? $kelasId : null,
            'mata_pelajaran_id' => $mapelId > 0 ? $mapelId : null,
            'judul'             => trim((string) $validated['judul']),
            'instruksi'         => $instruksi,
            'batas_waktu'       => $validated['batas_waktu'] ?? null,
            'created_at'        => $now,
            'updated_at'        => $now,
        ];

        $filtered = [];
        foreach ($insertData as $kolom => $nilai) {
            if (Schema::hasColumn('tugas', $kolom)) {
                $filtered[$kolom] = $nilai;
            }
        }

        if (array_key_exists('instruksi', $filtered) && ($filtered['instruksi'] === null || $filtered['instruksi'] === '')) {
            $filtered['instruksi'] = $instruksi;
        }

        DB::table('tugas')->insert($filtered);

        return back()->with('success', 'Tugas siswa berhasil ditambahkan.');
    }

    public function storeAbsensi(Request $request)
    {
        $request->validate([
            'siswa_id' => ['required'],
            'status'   => ['required', 'string', 'max:30'],
        ]);

        $guruId = $this->resolveGuruId(Auth::user());
        $tanggal = $request->tanggal ?: now()->toDateString();

        $candidates = [
            'guru_id'           => $guruId > 0 ? $guruId : null,
            'siswa_id'          => $request->siswa_id,
            'kelas_id'          => $request->kelas_id,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'tanggal'           => $tanggal,
            'status'            => $request->status,
            'keterangan'        => $request->keterangan,
        ];

        $data = [];
        foreach ($candidates as $kolom => $nilai) {
            if (Schema::hasColumn('absensis', $kolom)) {
                $data[$kolom] = $nilai;
            }
        }

        Absensi::create($data);

        return back()->with('success', 'Absensi siswa berhasil disimpan.');
    }

    public function storeNilai(Request $request)
    {
        $request->validate([
            'siswa_id'    => ['required'],
            'nilai_tugas' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'nilai_uts'   => ['nullable', 'numeric', 'min:0', 'max:100'],
            'nilai_uas'   => ['nullable', 'numeric', 'min:0', 'max:100'],
            'nilai'       => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $guruId = $this->resolveGuruId(Auth::user());
        $tugas = (float) ($request->nilai_tugas ?? 0);
        $uts   = (float) ($request->nilai_uts ?? 0);
        $uas   = (float) ($request->nilai_uas ?? 0);
        $akhir = $request->filled('nilai')
            ? (float) $request->nilai
            : round(($tugas * 0.3) + ($uts * 0.3) + ($uas * 0.4), 2);

        $candidates = [
            'guru_id'           => $guruId > 0 ? $guruId : null,
            'siswa_id'          => $request->siswa_id,
            'kelas_id'          => $request->kelas_id,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'nilai_tugas'       => $request->nilai_tugas,
            'nilai_uts'         => $request->nilai_uts,
            'nilai_uas'         => $request->nilai_uas,
            'nilai_akhir'       => $akhir,
            'nilai'             => $akhir,
            'catatan_guru'      => $request->catatan_guru,
        ];

        $data = [];
        foreach ($candidates as $kolom => $nilai) {
            if (Schema::hasColumn('nilais', $kolom)) {
                $data[$kolom] = $nilai;
            }
        }

        Nilai::create($data);

        return back()->with('success', 'Nilai siswa berhasil disimpan.');
    }
}