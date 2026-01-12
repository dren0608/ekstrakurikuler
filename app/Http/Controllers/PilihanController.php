<?php

namespace App\Http\Controllers;

use App\Models\Ekskul;
use App\Models\Pilihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PilihanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Store a student's choice for an ekskul
    public function store(Request $request, Ekskul $ekskul)
    {
        $user = $request->user();

        if (!$user || $user->role !== 'murid') {
            abort(403, 'Only students can select ekskul.');
        }

        // Prevent duplicate selection
        if (Pilihan::where('user_id', $user->id)->where('ekskul_id', $ekskul->id)->exists()) {
            return redirect()->back()->with('status', 'Kamu sudah memilih ekskul ini.');
        }

        // Limit maximum number of selections per student
        if ($user->pilihans()->count() >= 4) {
            return redirect()->back()->with('status', 'Batas pilihan tercapai (maksimal 4 ekskul).');
        }

        // Create pilihan as pending — admin must accept/reject
        $pilihan = Pilihan::create([
            'user_id' => $user->id,
            'ekskul_id' => $ekskul->id,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('status', 'Pilihan dikirim, menunggu konfirmasi admin.');
    }

    // Admin or primary guru/guru_ekskul: list pending selections (filtered for guru roles)
    public function index(Request $request)
    {
        $user = $request->user();
        if ($user && ($user->isRole('guru') || $user->isRole('guru_ekskul'))) {
            $pilihans = Pilihan::with(['user','ekskul'])->where('status','pending')->whereHas('ekskul', function($q) use ($user){ $q->where('primary_guru_id', $user->id); })->orderBy('created_at','desc')->get();
        } else {
            $pilihans = Pilihan::with(['user','ekskul'])->where('status','pending')->orderBy('created_at','desc')->get();
        }

        return view('pilihans.index', compact('pilihans'));
    }

    // Admin or primary guru/guru_ekskul accepts a pending pilihan (if capacity allows)
    public function accept(Pilihan $pilihan)
    {
        $user = auth()->user();
        if (!($user && ($user->isRole('admin') || (($user->isRole('guru') || $user->isRole('guru_ekskul')) && $pilihan->ekskul && $pilihan->ekskul->primary_guru_id === $user->id)))) {
            abort(403);
        }

        if ($pilihan->status !== 'pending') {
            return redirect()->back()->with('status', 'Pilihan sudah diproses.');
        }

        $ekskul = $pilihan->ekskul;
        $acceptedCount = $ekskul->pilihans()->where('status','accepted')->lockForUpdate()->count();

        if ($acceptedCount >= $ekskul->capacity) {
            $pilihan->status = 'rejected';
            $pilihan->save();
            return redirect()->back()->with('status', 'Kapasitas penuh; pilihan ditolak.');
        }

        $pilihan->status = 'accepted';
        $pilihan->save();

        return redirect()->back()->with('status', 'Pilihan diterima.');
    }

    // Admin or primary guru/guru_ekskul rejects a pending pilihan
    public function reject(Pilihan $pilihan)
    {
        $user = auth()->user();
        if (!($user && ($user->isRole('admin') || (($user->isRole('guru') || $user->isRole('guru_ekskul')) && $pilihan->ekskul && $pilihan->ekskul->primary_guru_id === $user->id)))) {
            abort(403);
        }

        if ($pilihan->status !== 'pending') {
            return redirect()->back()->with('status', 'Pilihan sudah diproses.');
        }

        $pilihan->status = 'rejected';
        $pilihan->save();

        return redirect()->back()->with('status', 'Pilihan ditolak.');
    }

    // Optional: allow student to cancel their pilihan
    public function destroy(Request $request, Pilihan $pilihan)
    {
        $user = $request->user();
        if (!$user || $user->id !== $pilihan->user_id) {
            abort(403);
        }

        $pilihan->delete();
        return redirect()->back()->with('status', 'Pilihan dibatalkan.');
    }
}
