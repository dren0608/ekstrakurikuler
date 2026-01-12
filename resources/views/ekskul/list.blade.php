@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold mb-4">Daftar Ekskul</h1>

    @if(session('status'))
        <div class="mb-4 text-sm text-green-700 bg-green-100 border border-green-200 p-3 rounded">
            {{ session('status') }}
        </div>
    @endif

    @if($ekskuls->isEmpty())
        <div class="text-gray-600">Belum ada ekskul tersedia.</div>
    @else
        <table class="w-full border-collapse">
            <thead>
                <tr class="text-left border-b">
                    <th class="py-2">Nama</th>
                    <th class="py-2">Deskripsi</th>
                    <th class="py-2">Kapasitas</th>
                    <th class="py-2">Guru</th>
                    <th class="py-2">Tersedia</th>
                    <th class="py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ekskuls as $e)
                    <tr class="border-b">
                        <td class="py-3">{{ $e->name }}</td>
                        <td class="py-3">{{ $e->description }}</td>
                        <td class="py-3">{{ $e->capacity }}</td>
                        <td class="py-3">{{ optional($e->primaryGuru)->name ?? '-' }}</td>
                        <td class="py-3">{{ max(0, ($e->capacity - ($e->accepted_count ?? 0))) }}</td>
                        <td class="py-3">
                            @if(isset($userPilihanMap[$e->id]))
                                <form action="{{ route('pilih-ekskul.destroy', $userPilihanMap[$e->id]) }}" method="POST" onsubmit="return confirm('Batalkan pilihan?')" style="display:inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600">Batalkan</button>
                                </form>
                            @else
                                <form action="{{ route('pilih-ekskul.store', $e) }}" method="POST" style="display:inline-block">
                                    @csrf
                                    <button class="bg-indigo-600 text-white px-3 py-1 rounded {{ ($e->accepted_count ?? 0) >= $e->capacity ? 'opacity-50 cursor-not-allowed' : '' }}" {{ ($e->accepted_count ?? 0) >= $e->capacity ? 'disabled' : '' }}>
                                        Pilih
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection