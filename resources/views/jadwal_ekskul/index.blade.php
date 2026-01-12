@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Jadwal Ekskul</h1>
        @if(auth()->user() && (auth()->user()->isRole('admin') || auth()->user()->isRole('guru') || auth()->user()->isRole('guru_ekskul')))
            <a href="{{ route('jadwal-ekskul.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">Tambah Jadwal</a>
        @endif
    </div>

    <table class="w-full border-collapse">
        <thead>
            <tr class="text-left border-b">
                <th class="py-2">Ekskul</th>
                <th class="py-2">Hari</th>
                <th class="py-2">Waktu</th>
                <th class="py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jadwals as $j)
                <tr class="border-b">
                    <td class="py-3">{{ optional($j->ekskul)->name }}</td>
                    <td class="py-3">{{ $j->hari }}</td>
                    <td class="py-3">{{ $j->start_time }} - {{ $j->end_time }}</td>
                    <td class="py-3">
                        @if(auth()->user() && (auth()->user()->isRole('admin') || ((auth()->user()->isRole('guru') || auth()->user()->isRole('guru_ekskul')) && optional($j->ekskul)->primary_guru_id === auth()->id())))
                            <a href="{{ route('jadwal-ekskul.edit', $j) }}" class="text-indigo-600 mr-2">Edit</a>
                            <form action="{{ route('jadwal-ekskul.destroy', $j) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Hapus jadwal?')">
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