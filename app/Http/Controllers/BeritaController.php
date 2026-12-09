<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $beritas = Berita::with('penulis')
            ->where('status', 'Publish')
            ->when($search, fn($q) => $q->where('judul', 'like', "%{$search}%"))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('frontend.berita', compact('beritas', 'search'));
    }

    public function show($slug)
    {
        $berita = Berita::with('penulis')->where('slug', $slug)->where('status', 'Publish')->firstOrFail();
        $berita->increment('dilihat');

        $beritaLainnya = Berita::where('status', 'Publish')
            ->where('id', '!=', $berita->id)
            ->latest()
            ->take(4)
            ->get();

        return view('frontend.berita-detail', compact('berita', 'beritaLainnya'));
    }
}