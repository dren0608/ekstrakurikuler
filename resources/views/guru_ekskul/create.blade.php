@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-md mx-auto">
    <h1 class="text-xl font-bold mb-4">Tambah Penugasan Guru Ekskul</h1>

    @if($errors->any())
        <div class="mb-4 text-sm text-red-700 bg-red-100 border border-red-200 p-3 rounded">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('guru-ekskul.store') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm text-gray-700">Guru</label>
            <select name="user_id" class="mt-1 w-full px-4 py-2 border rounded-md">
                @foreach($gurus as $g)
                    <option value="{{ $g->id }}">{{ $g->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm text-gray-700">Ekskul</label>
            <select name="ekskul_id" class="mt-1 w-full px-4 py-2 border rounded-md">
                @foreach($ekskuls as $k)
                    <option value="{{ $k->id }}">{{ $k->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <button class="w-full bg-indigo-600 text-white px-4 py-2 rounded">Simpan</button>
        </div>
    </form>
</div>
@endsection