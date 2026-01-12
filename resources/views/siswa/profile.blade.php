@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Profil Saya</h1>

    <div class="space-y-2">
        <div><strong>Nama:</strong> {{ $user->name }}</div>
        <div><strong>NIS:</strong> {{ $user->nis ?? '-' }}</div>
        <div><strong>Jurusan:</strong> {{ $user->jurusan ?? '-' }}</div>
        <div><strong>Kelas:</strong> {{ $user->kelas ?? '-' }}</div>
        <div><strong>Role:</strong> {{ $user->role }}</div>
        <div>
            <strong>Ekskul diterima:</strong>
            @if($accepted->isEmpty())
                -
            @else
                <ul class="list-disc list-inside">
                    @foreach($accepted as $p)
                        <li>{{ $p->ekskul->name }} — Kehadiran: {{ $user->attendancePercentage($p->ekskul->id) ?? '-' }}%</li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
@endsection
