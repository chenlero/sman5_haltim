<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Setting;

class KontakController extends Controller
{
    public function index()
    {
        $profil = Profile::first();
        $setting = Setting::first();

        return view('frontend.kontak', compact('profil', 'setting'));
    }
}
