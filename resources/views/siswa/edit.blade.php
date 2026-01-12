@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-md mx-auto">
    <h1 class="text-xl font-bold mb-4">Edit Siswa</h1>

    @if($errors->any())
        <div class="mb-4 text-sm text-red-700 bg-red-100 border border-red-200 p-3 rounded">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('siswa.update', $siswa) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm text-gray-700">Nama</label>
            <input type="text" name="name" value="{{ old('name', $siswa->name) }}" required class="mt-1 w-full px-4 py-2 border rounded-md">
        </div>

        <div>
            <label class="block text-sm text-gray-700">NIS</label>
            <input type="text" name="nis" value="{{ old('nis', $siswa->nis) }}" required class="mt-1 w-full px-4 py-2 border rounded-md">
        </div>

        <div>
            <label class="block text-sm text-gray-700">Kelas</label>
            <input type="text" name="kelas" value="{{ old('kelas', $siswa->kelas) }}" class="mt-1 w-full px-4 py-2 border rounded-md">
        </div>

        <div>
            <label class="block text-sm text-gray-700">Jurusan</label>
            <input type="text" name="jurusan" value="{{ old('jurusan', $siswa->jurusan) }}" class="mt-1 w-full px-4 py-2 border rounded-md">
        </div>

        <!-- Email and password fields removed from edit form; they are managed separately -->

        <div>
            <button class="w-full bg-indigo-600 text-white px-4 py-2 rounded">Update</button>
        </div>
    </form>
</div>
@endsection