@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Nilai Ekskul</h1>
        @if(auth()->user() && (auth()->user()->isRole('admin') || auth()->user()->isRole('guru') || auth()->user()->isRole('guru_ekskul')))
            <a href="{{ route('nilai.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">Tambah / Edit Nilai</a>
        @endif
    </div>

    <table class="w-full border-collapse">
        <thead>
            <tr class="text-left border-b">
                <th class="py-2">Ekskul</th>
                <th class="py-2">Siswa</th>
                <th class="py-2">Nilai</th>
                <th class="py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($nilais as $n)
                <tr class="border-b">
                    <td class="py-3">
                        {{ optional($n->ekskul)->name }}
                        @if(auth()->user() && (auth()->user()->isRole('admin') || ((auth()->user()->isRole('guru') || auth()->user()->isRole('guru_ekskul')) && optional($n->ekskul)->primary_guru_id === auth()->id())))
                            @php $ekskulId = optional($n->ekskul)->id; @endphp
                            @if($ekskulId)
                                <a href="{{ route('nilai.print_ekskul', $ekskulId) }}" class="text-sm text-gray-700 ml-2">Cetak</a>
                                <a href="{{ route('nilai.export_ekskul', $ekskulId) }}" class="text-sm text-gray-700 ml-2">Excel</a>
                            @endif
                        @endif
                    </td>
                    <td class="py-3">{{ optional($n->user)->name }}</td>
                    <td class="py-3">{{ $n->nilai ?? '-' }}</td>
                    <td class="py-3">
                        @if(auth()->user() && (auth()->user()->isRole('admin') || ((auth()->user()->isRole('guru') || auth()->user()->isRole('guru_ekskul')) && optional($n->ekskul)->primary_guru_id === auth()->id())))
                            <form action="{{ route('nilai.destroy', $n) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Hapus nilai?')">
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