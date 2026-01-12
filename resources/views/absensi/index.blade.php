@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Absensi</h1>
        <a href="{{ route('absensi.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">Tambah Absensi</a>
    </div>

    <table class="w-full border-collapse">
        <thead>
            <tr class="text-left border-b">
                <th class="py-2">Ekskul</th>
                <th class="py-2">Siswa</th>
                <th class="py-2">Kehadiran (%)</th>
                <th class="py-2">Tanggal</th>
                <th class="py-2">Hadir</th>
                <th class="py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($absensis as $a)
                <tr class="border-b">
                    <td class="py-3">{{ optional($a->ekskul)->name }}</td>
                    <td class="py-3">{{ optional($a->user)->name }}</td>
                    @php
                        $percent = optional($a->user)->attendancePercentage(optional($a->ekskul)->id);
                    @endphp
                    <td class="py-3">{{ $percent !== null ? $percent.'%' : '-' }}</td>
                    <td class="py-3">{{ $a->tanggal->format('Y-m-d') }}</td>
                    <td class="py-3">{{ $a->present ? 'Ya' : 'Tidak' }}</td>
                    <td class="py-3">
                        @if(auth()->user() && (auth()->user()->isRole('admin') || ((auth()->user()->isRole('guru') || auth()->user()->isRole('guru_ekskul')) && optional($a->ekskul)->primary_guru_id === auth()->id())))
                            <form action="{{ route('absensi.destroy', $a) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Hapus absensi?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600">Hapus</button>
                            </form>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection