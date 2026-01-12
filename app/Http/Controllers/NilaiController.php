<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Ekskul;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // admin and guru (including guru_ekskul) can manage nilai; students can view their own via my() and printMy()
        $this->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin,guru,guru_ekskul')->except(['my','printMy']);
        $this->middleware(\App\Http\Middleware\RoleMiddleware::class . ':murid')->only(['my','printMy']);
    }

    public function index()
    {
        if (auth()->check() && (auth()->user()->isRole('guru') || auth()->user()->isRole('guru_ekskul'))) {
            $nilais = Nilai::with(['ekskul','user'])
                ->whereHas('ekskul', function($q){ $q->where('primary_guru_id', auth()->id()); })
                ->orderBy('updated_at', 'desc')
                ->get();
        } else {
            $nilais = Nilai::with(['ekskul','user'])->orderBy('updated_at', 'desc')->get();
        }
        return view('nilai.index', compact('nilais'));
    }

    public function create()
    {
        if (auth()->check() && (auth()->user()->isRole('guru') || auth()->user()->isRole('guru_ekskul'))) {
            $ekskuls = Ekskul::where('primary_guru_id', auth()->id())->orderBy('name')->get();
        } else {
            $ekskuls = Ekskul::orderBy('name')->get();
        }
        return view('nilai.create', compact('ekskuls'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'ekskul_id' => ['required','exists:ekskuls,id'],
            'user_id' => ['required','exists:users,id'],
            'nilai' => ['nullable','numeric','between:0,100'],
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

        Nilai::updateOrCreate(['ekskul_id' => $data['ekskul_id'], 'user_id' => $data['user_id']], $data);

        return redirect()->route('nilai.index')->with('status', 'Nilai disimpan.');
    }

    public function destroy(Nilai $nilai)
    {
        if (auth()->check() && (auth()->user()->isRole('guru') || auth()->user()->isRole('guru_ekskul'))) {
            if (!$nilai->ekskul || $nilai->ekskul->primary_guru_id !== auth()->id()) {
                abort(403);
            }
        }
        $nilai->delete();
        return redirect()->route('nilai.index')->with('status', 'Nilai dihapus.');
    }

    // Export nilai for an ekskul as CSV (admin or primary guru)
    public function exportByEkskul(Ekskul $ekskul)
    {
        $user = auth()->user();
        if (!($user && ($user->isRole('admin') || (($user->isRole('guru') || $user->isRole('guru_ekskul')) && $ekskul->primary_guru_id === $user->id)))) {
            abort(403);
        }

        $nilais = Nilai::with('user')->where('ekskul_id', $ekskul->id)->get();

        $filename = 'nilai-ekskul-'.($ekskul->id ?? 'export').'.csv';

        $callback = function() use ($nilais) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Siswa','Nilai','Keterangan']);
            foreach ($nilais as $n) {
                fputcsv($handle, [optional($n->user)->name, $n->nilai, $n->keterangan]);
            }
            fclose($handle);
        };

        return response()->streamDownload($callback, $filename, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ]);
    }
    /**
     * Printable nilai listing for a specific ekskul (for admin or primary guru)
     */
    public function printByEkskul(Ekskul $ekskul)
    {
        $user = auth()->user();
        if (!($user && ($user->isRole('admin') || (($user->isRole('guru') || $user->isRole('guru_ekskul')) && $ekskul->primary_guru_id === $user->id)))) {
            abort(403);
        }

        $nilais = Nilai::with('user')->where('ekskul_id', $ekskul->id)->get();
        return view('nilai.print_by_ekskul', compact('nilais','ekskul'));
    }

    /**
     * Show nilai for the authenticated student (murid)
     */
    public function my()
    {
        $nilais = Nilai::with('ekskul')->where('user_id', auth()->id())->get();
        return view('nilai.my', compact('nilais'));
    }

    /**
     * Printable view of the authenticated student's nilai
     */
    public function printMy()
    {
        $nilais = Nilai::with('ekskul')->where('user_id', auth()->id())->get();
        return view('nilai.print', compact('nilais'));
    }
}
