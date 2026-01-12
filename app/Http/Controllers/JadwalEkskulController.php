<?php

namespace App\Http\Controllers;

use App\Models\JadwalEkskul;
use App\Models\Ekskul;
use Illuminate\Http\Request;

class JadwalEkskulController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin,guru,guru_ekskul')->except(['index']);
    }

    public function index()
    {
        if (auth()->check() && (auth()->user()->isRole('guru') || auth()->user()->isRole('guru_ekskul'))) {
            $jadwals = JadwalEkskul::with('ekskul')->whereHas('ekskul', function($q){ $q->where('primary_guru_id', auth()->id()); })->orderBy('hari')->get();
        } else {
            $jadwals = JadwalEkskul::with('ekskul')->orderBy('hari')->get();
        }
        return view('jadwal_ekskul.index', compact('jadwals'));
    }

    public function create()
    {
        if (auth()->check() && (auth()->user()->isRole('guru') || auth()->user()->isRole('guru_ekskul'))) {
            $ekskuls = Ekskul::where('primary_guru_id', auth()->id())->orderBy('name')->get();
        } else {
            $ekskuls = Ekskul::orderBy('name')->get();
        }
        return view('jadwal_ekskul.create', compact('ekskuls'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ekskul_id' => ['required','exists:ekskuls,id'],
            'hari' => ['required','string','max:50'],
            'start_time' => ['nullable','date_format:H:i'],
            'end_time' => ['nullable','date_format:H:i'],
        ]);

        // If the user is a guru or guru_ekskul, ensure they own the ekskul
        if (auth()->check() && (auth()->user()->isRole('guru') || auth()->user()->isRole('guru_ekskul'))) {
            if (!Ekskul::where('id', $data['ekskul_id'])->where('primary_guru_id', auth()->id())->exists()) {
                abort(403, 'Anda tidak berwenang menambah jadwal untuk ekskul ini.');
            }
        }

        JadwalEkskul::create($data);

        return redirect()->route('jadwal-ekskul.index')->with('status', 'Jadwal dibuat.');
    }

    public function edit(JadwalEkskul $jadwalEkskul)
    {
        if (auth()->check() && (auth()->user()->isRole('guru') || auth()->user()->isRole('guru_ekskul'))) {
            if ($jadwalEkskul->ekskul && $jadwalEkskul->ekskul->primary_guru_id !== auth()->id()) {
                abort(403, 'Anda tidak berwenang mengedit jadwal ini.');
            }
            $ekskuls = Ekskul::where('primary_guru_id', auth()->id())->orderBy('name')->get();
        } else {
            $ekskuls = Ekskul::orderBy('name')->get();
        }
        return view('jadwal_ekskul.edit', ['jadwal' => $jadwalEkskul, 'ekskuls' => $ekskuls]);
    }

    public function update(Request $request, JadwalEkskul $jadwalEkskul)
    {
        $data = $request->validate([
            'ekskul_id' => ['required','exists:ekskuls,id'],
            'hari' => ['required','string','max:50'],
            'start_time' => ['nullable','date_format:H:i'],
            'end_time' => ['nullable','date_format:H:i'],
        ]);

        // If guru or guru_ekskul, ensure they own the jadwal's ekskul or the new ekskul
        if (auth()->check() && (auth()->user()->isRole('guru') || auth()->user()->isRole('guru_ekskul'))) {
            if ($jadwalEkskul->ekskul && $jadwalEkskul->ekskul->primary_guru_id !== auth()->id()) {
                abort(403, 'Anda tidak berwenang mengedit jadwal ini.');
            }
            if (!Ekskul::where('id', $data['ekskul_id'])->where('primary_guru_id', auth()->id())->exists()) {
                abort(403, 'Anda tidak berwenang mengaitkan jadwal ke ekskul ini.');
            }
        }

        $jadwalEkskul->update($data);

        return redirect()->route('jadwal-ekskul.index')->with('status', 'Jadwal diperbarui.');
    }

    public function destroy(JadwalEkskul $jadwalEkskul)
    {
        if (auth()->check() && (auth()->user()->isRole('guru') || auth()->user()->isRole('guru_ekskul'))) {
            if (!$jadwalEkskul->ekskul || $jadwalEkskul->ekskul->primary_guru_id !== auth()->id()) {
                abort(403, 'Anda tidak berwenang menghapus jadwal ini.');
            }
        }
        $jadwalEkskul->delete();
        return redirect()->route('jadwal-ekskul.index')->with('status', 'Jadwal dihapus.');
    }
}

