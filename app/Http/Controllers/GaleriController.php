<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\Galeri;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    public function index(Request $request)
    {
        $tipe = $request->query('tipe');

        $galeris = Galeri::when($tipe, fn($q) => $q->where('tipe', $tipe))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('frontend.galeri', compact('galeris', 'tipe'));
    }

    public function fasilitas()
    {
        $fasilitas = Fasilitas::orderBy('nama_fasilitas')->get();
        return view('frontend.fasilitas', compact('fasilitas'));
    }
}