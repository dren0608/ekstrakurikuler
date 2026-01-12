@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Daftar Siswa</h1>
        <a href="{{ route('siswa.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">Tambah Siswa</a>
    </div>

    <table class="w-full border-collapse">
        <thead>
            <tr class="text-left border-b">
                <th class="py-2">Nama</th>
                <th class="py-2">NIS</th>
                <th class="py-2">Jurusan</th>
                <th class="py-2">Kelas</th>
                <th class="py-2">Ekskul (Kehadiran)</th>
                <th class="py-2">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($siswas as $s)
                <tr class="border-b">
                    <td class="py-3">{{ $s->name }}</td>
                    <td class="py-3">{{ $s->nis }}</td>
                    <td class="py-3">{{ $s->jurusan }}</td>
                    <td class="py-3">{{ $s->kelas }}</td>
                    <td class="py-3">
                        @php
                            $accepted = $s->pilihans ?? collect();
                            $eksList = $accepted->map(function($p) use ($s){
                                $name = optional($p->ekskul)->name ?? '-';
                                $percent = optional($p->ekskul)->id ? $s->attendancePercentage($p->ekskul->id) : null;
                                return $name . ($percent !== null ? ' (' . $percent . '%)' : '');
                            })->filter()->values();
                        @endphp
                        {{ $eksList->isEmpty() ? '-' : $eksList->implode(', ') }}
                    </td>
                    <td class="py-3">
                        <a href="{{ route('siswa.edit', $s) }}" class="text-indigo-600 mr-2">Edit</a>
                        <form action="{{ route('siswa.destroy', $s) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Hapus siswa ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection