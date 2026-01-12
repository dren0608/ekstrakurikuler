@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Dashboard</h1>

    <p>Welcome, <strong>{{ auth()->user()->name }}</strong> — role: <strong>{{ auth()->user()->role }}</strong></p>

    @if(auth()->user()->role === 'admin')
        <div class="mt-4 mb-6 space-x-2">
            <a href="{{ route('register.form') }}" class="bg-blue-500 text-white px-3 py-1 rounded">Register user</a>
            <a href="{{ route('siswa.index') }}" class="bg-gray-700 text-white px-3 py-1 rounded">Siswa</a>
            <a href="{{ route('guru-ekskul.index') }}" class="bg-gray-700 text-white px-3 py-1 rounded">Guru Ekskul</a>
            <a href="{{ route('ekskul.index') }}" class="bg-gray-700 text-white px-3 py-1 rounded">Ekskul</a>
            <a href="{{ route('jadwal-ekskul.index') }}" class="bg-gray-700 text-white px-3 py-1 rounded">Jadwal Ekskul</a>
            <a href="{{ route('absensi.index') }}" class="bg-gray-700 text-white px-3 py-1 rounded">Absensi</a>
            <a href="{{ route('nilai.index') }}" class="bg-gray-700 text-white px-3 py-1 rounded">Nilai</a>
            @php $pending = \App\Models\Pilihan::where('status','pending')->count(); @endphp
            <a href="{{ route('pilihans.index') }}" class="bg-yellow-500 text-black px-3 py-1 rounded">Pilihan (Pending: {{ $pending }})</a>
        </div>
    @endif



    @if(auth()->user() && (auth()->user()->role === 'guru' || auth()->user()->role === 'guru_ekskul'))
        @php $pending = \App\Models\Pilihan::where('status','pending')->whereHas('ekskul', function($q){ $q->where('primary_guru_id', auth()->id()); })->count(); @endphp
        <div class="mt-4 mb-6 space-x-2">
            <a href="{{ route('jadwal-ekskul.index') }}" class="bg-gray-700 text-white px-3 py-1 rounded">Jadwal Ekskul Saya</a>
            <a href="{{ route('absensi.index') }}" class="bg-gray-700 text-white px-3 py-1 rounded">Absensi</a>
            <a href="{{ route('nilai.index') }}" class="bg-gray-700 text-white px-3 py-1 rounded">Nilai</a>
            <a href="{{ route('pilihans.index') }}" class="bg-yellow-500 text-black px-3 py-1 rounded">Pilihan (Pending: {{ $pending }})</a>
        </div>
    @endif

    @if(auth()->user()->role === 'murid')
        <div class="mt-4 mb-6 space-x-2">
            <a href="{{ route('jadwal-ekskul.index') }}" class="bg-gray-700 text-white px-3 py-1 rounded">Jadwal Ekskul</a>
            <a href="{{ route('guru-ekskul.index') }}" class="bg-gray-700 text-white px-3 py-1 rounded">Guru Ekskul</a>
            <a href="{{ route('siswa.profile') }}" class="bg-indigo-500 text-white px-3 py-1 rounded">Profil Saya</a>
            <a href="{{ route('nilai.me') }}" class="bg-indigo-500 text-white px-3 py-1 rounded">Nilai Saya</a>
        </div>
    @endif

    {{-- Ekskul list & selection (for murid) --}}
    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach(\App\Models\Ekskul::all() as $ekskul)
            <div class="p-4 border rounded bg-gray-50">
                <h3 class="font-semibold">{{ $ekskul->name }}</h3>
                <p class="text-sm text-gray-600">{{ $ekskul->description }}</p>
                <p class="text-sm mt-2">Kapasitas: <strong>{{ $ekskul->capacity }}</strong></p>
                <p class="text-sm">Tersedia: <strong>{{ max(0, $ekskul->capacity - $ekskul->pilihans()->where('status','accepted')->count()) }}</strong></p>

                @if(auth()->user()->role === 'murid')
                    @php
                        $selected = auth()->user()->pilihans()->where('ekskul_id', $ekskul->id)->first();
                    @endphp

                    @if($selected)
                        <p class="mt-2 text-sm">Status pilihan: <strong>{{ $selected->status }}</strong></p>

                        <form method="POST" action="{{ route('pilih-ekskul.destroy', $selected) }}" class="mt-2">
                            @csrf
                            @method('DELETE')
                            <button class="text-sm text-red-600">Batalkan</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('pilih-ekskul.store', $ekskul) }}" class="mt-3">
                            @csrf
                            <button class="bg-indigo-600 text-white px-3 py-1 rounded">Pilih Ekskul</button>
                        </form>
                    @endif
                @endif
            </div>
        @endforeach
    </div>

    {{-- User's choices --}}
    <div class="mt-8">
        <h2 class="font-semibold">Pilihan Saya</h2>
        <ul class="mt-3">
            @forelse(auth()->user()->pilihans as $p)
                <li class="mb-2">{{ $p->ekskul->name }} — <strong>{{ $p->status }}</strong></li>
            @empty
                <li class="text-sm text-gray-600">Belum ada pilihan.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection