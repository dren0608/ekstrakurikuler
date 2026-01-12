<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'nis' => 'A0001',
            'username' => 'admin',
            'email' => 'admin@example.test',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);

        User::factory()->create([
            'name' => 'Guru',
            'nis' => 'G0001',
            'username' => 'guru',
            'email' => 'guru@example.test',
            'role' => 'guru',
            'password' => bcrypt('password'),
        ]);

        User::factory()->create([
            'name' => 'Guru Ekskul',
            'nis' => 'E0001',
            'username' => 'guru-ekskul',
            'email' => 'guru-ekskul@example.test',
            'role' => 'guru_ekskul',
            'password' => bcrypt('password'),
        ]);

        User::factory()->create([
            'name' => 'Murid',
            'nis' => 'M0001',
            'username' => 'M0001',
            'email' => 'murid@example.test',
            'role' => 'murid',
            'password' => bcrypt('password'),
        ]);
    }
}
