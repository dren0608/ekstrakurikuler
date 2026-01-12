@extends('layouts.auth')

@section('content')
<div class="bg-white/90 backdrop-blur rounded-2xl shadow-xl overflow-hidden">
    <div class="p-8">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Register User</h2>
            <p class="text-sm text-gray-600 mt-1">Hanya admin yang bisa menambahkan user baru</p>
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

        <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm text-gray-700">Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="mt-1 w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-indigo-400">
            </div>

            <div id="student-fields" class="space-y-4">
                <div class="student-field">
                    <label class="block text-sm text-gray-700">NIS</label>
                    <input type="text" name="nis" value="{{ old('nis') }}" class="mt-1 w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-indigo-400">
                </div>

                <div class="student-field">
                    <label class="block text-sm text-gray-700">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}" class="mt-1 w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-indigo-400">
                    <p class="mt-1 text-sm text-gray-500">Untuk murid, username akan otomatis diset menjadi NIS.</p>
                </div>

                <div class="student-field">
                    <label class="block text-sm text-gray-700">Kelas</label>
                    <input type="text" name="kelas" value="{{ old('kelas') }}" class="mt-1 w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-indigo-400">
                </div>

                <div class="student-field">
                    <label class="block text-sm text-gray-700">Jurusan</label>
                    <input type="text" name="jurusan" value="{{ old('jurusan') }}" class="mt-1 w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-indigo-400">
                </div>
            </div>

            <div>
                <label class="block text-sm text-gray-700">Email (optional)</label>
                <input type="email" name="email" value="{{ old('email') }}" class="mt-1 w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-indigo-400">
            </div>  

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-gray-700">Password</label>
                    <input type="password" name="password" required class="mt-1 w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-indigo-400">
                </div>
                <div>
                    <label class="block text-sm text-gray-700">Confirm</label>
                    <input type="password" name="password_confirmation" required class="mt-1 w-full px-4 py-2 border rounded-md focus:ring-2 focus:ring-indigo-400">
                </div>
            </div>

            <div>
                <label class="block text-sm text-gray-700">Role</label>
                <select name="role" id="role" class="mt-1 w-full px-4 py-2 border rounded-md">
                    <option value="murid" {{ old('role') == 'murid' ? 'selected' : '' }}>Murid</option>
                    <option value="guru" {{ old('role') == 'guru' ? 'selected' : '' }}>Guru</option>
                    <option value="guru_ekskul" {{ old('role') == 'guru_ekskul' ? 'selected' : '' }}>Guru Ekskul</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const role = document.getElementById('role');
                    const studentFields = document.querySelectorAll('.student-field');
                    const usernameField = document.querySelector('input[name="username"]');
                    const nisField = document.querySelector('input[name="nis"]');

                    function toggleStudentFields() {
                        if (role.value === 'murid') {
                            studentFields.forEach(container => {
                                container.style.display = '';
                                container.querySelectorAll('input').forEach(i => i.required = true);
                            });

                            // For murid, username is readonly and synced to nis
                            if (nisField) {
                                usernameField.value = nisField.value || '';
                            }
                            usernameField.readOnly = true;
                            usernameField.required = true;
                        } else {
                            studentFields.forEach(container => {
                                container.style.display = 'none';
                                container.querySelectorAll('input').forEach(i => { i.required = false; i.value = ''; });
                            });

                            // For guru roles, username is editable and required; for admin it's hidden
                            if (['guru','guru_ekskul'].includes(role.value)) {
                                usernameField.parentElement.style.display = '';
                                usernameField.readOnly = false;
                                usernameField.required = true;
                            } else {
                                usernameField.parentElement.style.display = 'none';
                                usernameField.readOnly = false;
                                usernameField.required = false;
                            }
                        }
                    }

                    if (nisField) {
                        nisField.addEventListener('input', function() {
                            if (role.value === 'murid') {
                                usernameField.value = this.value;
                            }
                        });
                    }

                    role.addEventListener('change', toggleStudentFields);
                    toggleStudentFields();
                });
            </script>

            <div>
                <button class="w-full bg-green-600 text-white px-4 py-2 rounded-md font-semibold">Buat User</button>
            </div> 
        </form>
    </div>
</div>
@endsection