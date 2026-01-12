@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Kelola Ekskul</h1>
        <a href="{{ route('ekskul.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">Tambah Ekskul</a>
    </div>

    <table class="w-full border-collapse">
        <thead>
            <tr class="text-left border-b">
                <th class="py-2">Nama</th>
                <th class="py-2">Deskripsi</th>
                <th class="py-2">Kapasitas</th>
                <th class="py-2">Guru</th>
                <th class="py-2">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ekskuls as $e)
                <tr class="border-b">
                    <td class="py-3">{{ $e->name }}</td>
                    <td class="py-3">{{ $e->description }}</td>
                    <td class="py-3">{{ $e->capacity }}</td>
                    <td class="py-3">{{ optional($e->primaryGuru)->name ?? '-' }}</td>
                    <td class="py-3">
                        <a href="{{ route('ekskul.edit', $e) }}" class="text-indigo-600 mr-2">Edit</a>
                        <form action="{{ route('ekskul.destroy', $e) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Hapus ekskul ini?')">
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