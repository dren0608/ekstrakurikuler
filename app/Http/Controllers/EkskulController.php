<?php

namespace App\Http\Controllers;

use App\Models\Ekskul;
use App\Models\User;
use Illuminate\Http\Request;

class EkskulController extends Controller
{
    public function __construct()
    {
        // Require authentication for all routes in this controller
        $this->middleware('auth');

        // Only admin can modify ekskul (create/edit/delete). Index is public to authenticated users.
        $this->middleware(\App\Http\Middleware\RoleMiddleware::class . ':admin')->except(['index']);
    }

    public function index(Request $request)
    {
        // Load accepted count per ekskul to compute availability safely
        $ekskuls = Ekskul::withCount(['pilihans as accepted_count' => function ($q) {
            $q->where('status', 'accepted');
        }])->orderBy('name')->get();

        // Admin sees management screen
        if ($request->user() && $request->user()->isRole('admin')) {
            return view('ekskul.index', compact('ekskuls'));
        }

        // For students (and other auth users), prepare the pilihan map (ekskul_id => pilihan_id)
        $userPilihanMap = [];
        if ($request->user()) {
            foreach ($request->user()->pilihans as $p) {
                $userPilihanMap[$p->ekskul_id] = $p->id;
            }
        }

        return view('ekskul.list', compact('ekskuls', 'userPilihanMap'));
    }

    public function create()
    {
        $gurus = User::whereIn('role', ['guru','guru_ekskul'])->orderBy('name')->get();
        return view('ekskul.create', compact('gurus'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'capacity' => ['required','integer','min:1'],
            'primary_guru_id' => ['nullable','exists:users,id'],
        ]);

        Ekskul::create($data);

        return redirect()->route('ekskul.index')->with('status', 'Ekskul berhasil dibuat.');
    }

    public function edit(Ekskul $ekskul)
    {
        $gurus = User::whereIn('role', ['guru','guru_ekskul'])->orderBy('name')->get();
        return view('ekskul.edit', compact('ekskul','gurus'));
    }

    public function update(Request $request, Ekskul $ekskul)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'capacity' => ['required','integer','min:1'],
            'primary_guru_id' => ['nullable','exists:users,id'],
        ]);

        $ekskul->update($data);

        return redirect()->route('ekskul.index')->with('status', 'Ekskul diperbarui.');
    }

    public function destroy(Ekskul $ekskul)
    {
        $ekskul->delete();
        return redirect()->route('ekskul.index')->with('status', 'Ekskul dihapus.');
    }
}
