<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $gurus = Guru::where('kategori', 'Guru')
            ->when($search, fn($q) => $q->where('nama', 'like', "%{$search}%")->orWhere('jabatan', 'like', "%{$search}%"))
            ->orderBy('nama')
            ->get();

        $tendiks = Guru::where('kategori', 'Tenaga Kependidikan')
            ->when($search, fn($q) => $q->where('nama', 'like', "%{$search}%")->orWhere('jabatan', 'like', "%{$search}%"))
            ->orderBy('nama')
            ->get();

        return view('frontend.guru', compact('gurus', 'tendiks', 'search'));
    }
}