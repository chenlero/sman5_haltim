<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Setting;

class ProfilController extends Controller
{
    public function index()
    {
        $profil = Profile::first();
        $setting = Setting::first();

        return view('frontend.profil', compact('profil', 'setting'));
    }
}
