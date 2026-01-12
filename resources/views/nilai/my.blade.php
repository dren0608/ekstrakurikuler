@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Nilai Saya</h1>
        <a href="{{ route('nilai.me.print') }}" target="_blank" class="bg-gray-700 text-white px-3 py-1 rounded">Cetak Nilai</a>
    </div>

    @if($nilais->isEmpty())
        <div class="text-gray-600">Belum ada nilai.</div>
    @else
        <table class="w-full border-collapse">
            <thead>
                <tr class="text-left border-b">
                    <th class="py-2">Ekskul</th>
                    <th class="py-2">Nilai</th>
                    <th class="py-2">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($nilais as $n)
                    <tr class="border-b">
                        <td class="py-3">{{ optional($n->ekskul)->name }}</td>
                        <td class="py-3">{{ $n->nilai ?? '-' }}</td>
                        <td class="py-3">{{ $n->keterangan ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
