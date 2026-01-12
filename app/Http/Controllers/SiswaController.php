<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SiswaController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', \App\Http\Middleware\RoleMiddleware::class . ':admin']);
    }

    public function index()
    {
        // Eager-load accepted pilihan and the related ekskul to avoid N+1 queries
        $siswas = User::where('role', 'murid')
            ->with(['pilihans' => function($q){ $q->where('status','accepted')->with('ekskul'); }])
            ->orderBy('name')
            ->get();

        return view('siswa.index', compact('siswas'));
    }

    public function create()
    {
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'nis' => ['required','string','max:50','unique:users,nis'],
            'kelas' => ['nullable','string','max:100'],
            'jurusan' => ['nullable','string','max:100'],
        ]);

        // generate a unique email using the nis and a random password for the siswa (stored hashed)
        $generatedEmail = $data['nis'] . '@siswa.local';
        $generatedPassword = Str::random(10);

        $user = User::create([
            'name' => $data['name'],
            'nis' => $data['nis'],
            'kelas' => $data['kelas'] ?? null,
            'jurusan' => $data['jurusan'] ?? null,
            'email' => $generatedEmail,
            'password' => Hash::make($generatedPassword),
            'role' => 'murid',
        ]);

        return redirect()->route('siswa.index')->with('status', 'Siswa dibuat.');
    }

    public function edit(User $siswa)
    {
        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, User $siswa)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'nis' => ['required','string','max:50','unique:users,nis,' . $siswa->id],
            'kelas' => ['nullable','string','max:100'],
            'jurusan' => ['nullable','string','max:100'],
        ]);

        $siswa->name = $data['name'];
        $siswa->nis = $data['nis'];
        $siswa->kelas = $data['kelas'] ?? null;
        $siswa->jurusan = $data['jurusan'] ?? null;
        $siswa->save();

        return redirect()->route('siswa.index')->with('status', 'Siswa diperbarui.');
    }

    public function destroy(User $siswa)
    {
        $siswa->delete();
        return redirect()->route('siswa.index')->with('status', 'Siswa dihapus.');
    }
}
