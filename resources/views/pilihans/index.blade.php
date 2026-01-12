@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">Pilihan Siswa (Pending)</h1>
    </div>

    @if(session('status'))
        <div class="mb-4 text-sm text-green-700 bg-green-100 border border-green-200 p-3 rounded">{{ session('status') }}</div>
    @endif

    @if($pilihans->isEmpty())
        <div class="text-gray-600">Tidak ada pilihan pending.</div>
    @else
        <table class="w-full border-collapse">
            <thead>
                <tr class="text-left border-b">
                    <th class="py-2">Siswa</th>
                    <th class="py-2">Ekskul</th>
                    <th class="py-2">Diajukan</th>
                    <th class="py-2">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pilihans as $p)
                    <tr class="border-b">
                        <td class="py-3">{{ $p->user->name }} ({{ $p->user->nis }})</td>
                        <td class="py-3">{{ $p->ekskul->name }}</td>
                        <td class="py-3">{{ $p->created_at->format('Y-m-d H:i') }}</td>
                        <td class="py-3">
                            @if(auth()->user() && (auth()->user()->isRole('admin') || ((auth()->user()->isRole('guru') || auth()->user()->isRole('guru_ekskul')) && optional($p->ekskul)->primary_guru_id === auth()->id())))
                                <form action="{{ route('pilihans.accept', $p) }}" method="POST" style="display:inline-block">
                                    @csrf
                                    <button class="bg-green-600 text-white px-3 py-1 rounded mr-2">Terima</button>
                                </form>
                                <form action="{{ route('pilihans.reject', $p) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Tolak pilihan ini?')">
                                    @csrf
                                    <button class="bg-red-600 text-white px-3 py-1 rounded">Tolak</button>
                                </form>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
