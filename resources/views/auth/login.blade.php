@extends('layouts.auth')

@section('content')
<div class="bg-white/90 backdrop-blur rounded-2xl shadow-xl overflow-hidden">
    <div class="p-8">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Selamat Datang</h2>
            <p class="text-sm text-gray-600 mt-1">Masuk untuk mengelola atau memilih ekskul</p>
        </div>

        @if($errors->any())
            <div class="mb-4 text-sm text-red-700 bg-red-100 border border-red-200 p-3 rounded">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm text-gray-700">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" required autofocus class="mt-1 w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-indigo-400">
            </div>

            <div>
                <label class="block text-sm text-gray-700">Password</label>
                <input type="password" name="password" required class="mt-1 w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-indigo-400">
            </div> 



            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="remember" class="form-checkbox"> <span>Remember me</span>
                </label>
                <a href="#" class="text-indigo-600 hover:underline">Butuh akun? Hubungi admin</a>
            </div>

            <div>
                <button type="submit" class="w-full bg-indigo-600 text-white px-4 py-2 rounded-md font-semibold">Masuk</button>
            </div>
        </form>

        <div class="mt-6 text-center text-xs text-gray-500">
            <span>Demo admin: <strong>A0001</strong> / <strong>password</strong></span>
        </div>
    </div>
</div>
@endsection