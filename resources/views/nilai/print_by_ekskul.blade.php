@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Nilai untuk {{ $ekskul->name }}</h1>

    <table class="w-full border-collapse">
        <thead>
            <tr class="text-left border-b">
                <th class="py-2">Siswa</th>
                <th class="py-2">Nilai</th>
                <th class="py-2">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($nilais as $n)
                <tr class="border-b">
                    <td class="py-3">{{ optional($n->user)->name }}</td>
                    <td class="py-3">{{ $n->nilai ?? '-' }}</td>
                    <td class="py-3">{{ $n->keterangan ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-6">
        <button onclick="window.print()" class="bg-gray-800 text-white px-4 py-2 rounded">Cetak</button>
        <a href="{{ route('nilai.index') }}" class="ml-2">Kembali</a>
    </div>
</div>
@endsection