<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(\App\Http\Middleware\RoleMiddleware::class . ':murid');
    }

    public function show()
    {
        $user = auth()->user();
        $accepted = $user->pilihans()->where('status', 'accepted')->with('ekskul')->get();

        return view('siswa.profile', compact('user', 'accepted'));
    }
}
