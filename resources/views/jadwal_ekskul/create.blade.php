@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-md mx-auto">
    <h1 class="text-xl font-bold mb-4">Tambah Jadwal Ekskul</h1>

    @if($errors->any())
        <div class="mb-4 text-sm text-red-700 bg-red-100 border border-red-200 p-3 rounded">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('jadwal-ekskul.store') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm text-gray-700">Ekskul</label>
            <select name="ekskul_id" class="mt-1 w-full px-4 py-2 border rounded-md">
                @foreach($ekskuls as $k)
                    <option value="{{ $k->id }}">{{ $k->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm text-gray-700">Hari</label>
            <input type="text" name="hari" value="{{ old('hari') }}" required class="mt-1 w-full px-4 py-2 border rounded-md">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-gray-700">Start Time (HH:MM)</label>
                <input type="text" name="start_time" value="{{ old('start_time') }}" class="mt-1 w-full px-4 py-2 border rounded-md">
            </div>
            <div>
                <label class="block text-sm text-gray-700">End Time (HH:MM)</label>
                <input type="text" name="end_time" value="{{ old('end_time') }}" class="mt-1 w-full px-4 py-2 border rounded-md">
            </div>
        </div>

        <div>
            <button class="w-full bg-indigo-600 text-white px-4 py-2 rounded">Simpan</button>
        </div>
    </form>
</div>
@endsection