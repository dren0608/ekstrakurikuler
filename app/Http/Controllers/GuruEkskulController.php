<?php

namespace App\Http\Controllers;

use App\Models\Ekskul;
use App\Models\User;
use Illuminate\Http\Request;

class GuruEkskulController extends Controller
{
    public function __construct()
    {
        // require authentication for all methods
        $this->middleware('auth');

        // only admin can manage assignments (create/store/destroy); index is accessible to authenticated users
        $this->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin')->except(['index']);
    }

    public function index()
    {
        $assignments = Ekskul::with('primaryGuru')->orderBy('name')->get();
        return view('guru_ekskul.index', compact('assignments'));
    }

    public function create()
    {
        $gurus = User::where('role', 'guru_ekskul')->orderBy('name')->get();
        $ekskuls = Ekskul::orderBy('name')->get();
        return view('guru_ekskul.create', compact('gurus', 'ekskuls'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required','exists:users,id'],
            'ekskul_id' => ['required','exists:ekskuls,id'],
        ]);

        $ekskul = Ekskul::findOrFail($data['ekskul_id']);
        $ekskul->primary_guru_id = $data['user_id'];
        $ekskul->save();

        return redirect()->route('guru-ekskul.index')->with('status', 'Guru ditugaskan ke ekskul.');
    }

    public function destroy(Ekskul $ekskul)
    {
        $ekskul->primary_guru_id = null;
        $ekskul->save();
        return redirect()->route('guru-ekskul.index')->with('status', 'Penugasan guru dibatalkan.');
    }
}
