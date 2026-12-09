<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Pengumuman;

class PengumumanController extends Controller
{
    public function index()
    {
        $pengumumans = Pengumuman::orderBy('tanggal_publish', 'desc')->paginate(10);
        return view('frontend.pengumuman', compact('pengumumans'));
    }

    public function agenda()
    {
        $agendas = Agenda::orderBy('tanggal_mulai', 'desc')->paginate(10);
        return view('frontend.agenda', compact('agendas'));
    }
}