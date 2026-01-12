@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Penugasan Guru Ekskul</h1>
        @if(auth()->user() && auth()->user()->isRole('admin'))
            <a href="{{ route('guru-ekskul.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">Tambah Penugasan</a>
        @endif
    </div>

    <table class="w-full border-collapse">
        <thead>
            <tr class="text-left border-b">
                <th class="py-2">Nama Ekskul</th>
                <th class="py-2">Nama Guru</th>
                <th class="py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assignments as $a)
                <tr class="border-b">
                    <td class="py-3">{{ $a->name }}</td>
                    <td class="py-3">{{ optional($a->primaryGuru)->name ?? '-' }}</td>
                    <td class="py-3">
                        @if(auth()->user() && auth()->user()->isRole('admin'))
                            @if($a->primary_guru_id)
                                <form action="{{ route('guru-ekskul.destroy', $a) }}" method="POST" onsubmit="return confirm('Batalkan penugasan?')" style="display:inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600">Batalkan</button>
                                </form>
                            @else
                                -
                            @endif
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