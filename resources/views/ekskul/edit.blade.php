@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-md mx-auto">
    <h1 class="text-xl font-bold mb-4">Edit Ekskul</h1>

    @if($errors->any())
        <div class="mb-4 text-sm text-red-700 bg-red-100 border border-red-200 p-3 rounded">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('ekskul.update', $ekskul) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm text-gray-700">Nama</label>
            <input type="text" name="name" value="{{ old('name', $ekskul->name) }}" required class="mt-1 w-full px-4 py-2 border rounded-md">
        </div>

        <div>
            <label class="block text-sm text-gray-700">Deskripsi</label>
            <textarea name="description" class="mt-1 w-full px-4 py-2 border rounded-md">{{ old('description', $ekskul->description) }}</textarea>
        </div>

        <div>
            <label class="block text-sm text-gray-700">Kapasitas</label>
            <input type="number" min="1" name="capacity" value="{{ old('capacity', $ekskul->capacity) }}" required class="mt-1 w-full px-4 py-2 border rounded-md">
        </div>

        <div>
            <label class="block text-sm text-gray-700">Guru Penanggung Jawab (opsional)</label>
            <select name="primary_guru_id" class="mt-1 w-full px-4 py-2 border rounded-md">
                <option value="">-- Pilih Guru --</option>
                @foreach($gurus as $g)
                    <option value="{{ $g->id }}" {{ (old('primary_guru_id', $ekskul->primary_guru_id) == $g->id) ? 'selected' : '' }}>{{ $g->name }} ({{ $g->username ?? $g->nis ?? '' }})</option>
                @endforeach
            </select>
        </div>

        <div>
            <button class="w-full bg-indigo-600 text-white px-4 py-2 rounded">Update</button>
        </div>
    </form>
</div>
@endsection