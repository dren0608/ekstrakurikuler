<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Ekskul;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin,guru,guru_ekskul'); // keep same (explicit)
    }

    public function index()
    {
        if (auth()->check() && (auth()->user()->isRole('guru') || auth()->user()->isRole('guru_ekskul'))) {
            $absensis = Absensi::with(['ekskul','user','jadwal'])
                ->whereHas('ekskul', function($q){ $q->where('primary_guru_id', auth()->id()); })
                ->orderBy('tanggal', 'desc')
                ->get();
        } else {
            $absensis = Absensi::with(['ekskul','user','jadwal'])->orderBy('tanggal', 'desc')->get();
        }
        return view('absensi.index', compact('absensis'));
    }

    public function create()
    {
        if (auth()->check() && (auth()->user()->isRole('guru') || auth()->user()->isRole('guru_ekskul'))) {
            $ekskuls = Ekskul::where('primary_guru_id', auth()->id())->orderBy('name')->get();
        } else {
            $ekskuls = Ekskul::orderBy('name')->get();
        }
        return view('absensi.create', compact('ekskuls'));
    }

    /**
     * Return accepted students for an ekskul (JSON)
     */
    public function siswas(Ekskul $ekskul)
    {
        // If the requester is a guru or guru_ekskul, ensure the ekskul belongs to them
        if (auth()->check() && (auth()->user()->isRole('guru') || auth()->user()->isRole('guru_ekskul')) && $ekskul->primary_guru_id !== auth()->id()) {
            abort(403);
        }

        $users = \App\Models\Pilihan::where('ekskul_id', $ekskul->id)
            ->where('status', 'accepted')
            ->with('user')
            ->get()
            ->pluck('user')
            ->unique('id')
            ->values()
            ->map(function($u){ return ['id' => $u->id, 'name' => $u->name, 'nis' => $u->nis ?? null]; });

        return response()->json($users);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ekskul_id' => ['required','exists:ekskuls,id'],
            'jadwal_id' => ['nullable','exists:jadwal_ekskuls,id'],
            'user_id' => ['required','exists:users,id'],
            'tanggal' => ['required','date'],
            'present' => ['boolean'],
            'keterangan' => ['nullable','string'],
        ]);

        // Ensure the selected user has an accepted pilihan for the selected ekskul
        if (!\App\Models\Pilihan::where('ekskul_id', $data['ekskul_id'])->where('user_id', $data['user_id'])->where('status', 'accepted')->exists()) {
            return back()->withErrors(['user_id' => 'Siswa tidak terdaftar untuk ekskul ini.'])->withInput();
        }

        // If guru or guru_ekskul, ensure ekskul belongs to them
        if (auth()->check() && (auth()->user()->isRole('guru') || auth()->user()->isRole('guru_ekskul'))) {
            if (!Ekskul::where('id', $data['ekskul_id'])->where('primary_guru_id', auth()->id())->exists()) {
                abort(403);
            }
        }

        Absensi::create($data);
        return redirect()->route('absensi.index')->with('status', 'Absensi dicatat.');
    }

    public function destroy(Absensi $absensi)
    {
        if (auth()->check() && (auth()->user()->isRole('guru') || auth()->user()->isRole('guru_ekskul'))) {
            if (!$absensi->ekskul || $absensi->ekskul->primary_guru_id !== auth()->id()) {
                abort(403);
            }
        }

        $absensi->delete();
        return redirect()->route('absensi.index')->with('status', 'Absensi dihapus.');
    }
}
