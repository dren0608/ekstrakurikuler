@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow max-w-md mx-auto">
    <h1 class="text-xl font-bold mb-4">Tambah Absensi</h1>

    @if($errors->any())
        <div class="mb-4 text-sm text-red-700 bg-red-100 border border-red-200 p-3 rounded">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('absensi.store') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm text-gray-700">Ekskul</label>
            <select name="ekskul_id" id="ekskul-select" class="mt-1 w-full px-4 py-2 border rounded-md">
                <option value="">-- Pilih Ekskul --</option>
                @foreach($ekskuls as $k)
                    <option value="{{ $k->id }}">{{ $k->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm text-gray-700">Siswa</label>
            <select name="user_id" id="siswa-select" required class="mt-1 w-full px-4 py-2 border rounded-md">
                <option value="">Pilih ekskul dulu</option>
            </select>
        </div>

        <div>
            <label class="block text-sm text-gray-700">Tanggal</label>
            <input type="date" name="tanggal" value="{{ old('tanggal', now()->format('Y-m-d')) }}" required class="mt-1 w-full px-4 py-2 border rounded-md">
        </div>

        <div>
            <label class="block text-sm text-gray-700">Hadir?</label>
            <select name="present" class="mt-1 w-full px-4 py-2 border rounded-md">
                <option value="1">Ya</option>
                <option value="0" selected>Tidak</option>
            </select>
        </div>

        <div>
            <button class="w-full bg-indigo-600 text-white px-4 py-2 rounded">Simpan</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    const ekskulSelect = document.getElementById('ekskul-select');
    const siswaSelect = document.getElementById('siswa-select');

    async function loadSiswa(ekskulId){
        siswaSelect.innerHTML = '<option value="">Memuat...</option>';
        try{
            const res = await fetch(`/ekskul/${ekskulId}/siswas`, { headers: { 'Accept': 'application/json' } });
            if(!res.ok){ throw new Error('fetch failed'); }
            const data = await res.json();
            if(!data.length){
                siswaSelect.innerHTML = '<option value="">Tidak ada siswa untuk ekskul ini</option>';
                return;
            }
            siswaSelect.innerHTML = data.map(u => `<option value="${u.id}">${u.name}${u.nis ? ' ('+u.nis+')' : ''}</option>`).join('');
        }catch(e){
            siswaSelect.innerHTML = '<option value="">Tidak dapat memuat siswa</option>';
        }
    }

    ekskulSelect.addEventListener('change', function(e){
        const id = e.target.value;
        if(id) loadSiswa(id);
        else siswaSelect.innerHTML = '<option value="">Pilih ekskul dulu</option>';
    });

    // load initially if an ekskul was pre-selected
    if(ekskulSelect && ekskulSelect.value){ loadSiswa(ekskulSelect.value); }
});
</script>
@endpush

@endsection