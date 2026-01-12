<?php

namespace Database\Seeders;

use App\Models\Ekskul;
use App\Models\JadwalEkskul;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Assign Guru Ekskul to first ekskul
        $guru = User::where('role', 'guru_ekskul')->first();
        $ekskul = Ekskul::first();
        if ($guru && $ekskul) {
            $ekskul->primary_guru_id = $guru->id;
            $ekskul->save();

            JadwalEkskul::updateOrCreate([
                'ekskul_id' => $ekskul->id,
                'hari' => 'Senin',
            ], ['start_time' => '15:00', 'end_time' => '16:30']);
        }

        // Create some jadwals for other ekskuls
        $others = Ekskul::skip(1)->take(4)->get();
        foreach ($others as $o) {
            JadwalEkskul::updateOrCreate(['ekskul_id' => $o->id, 'hari' => 'Rabu'], ['start_time' => '15:00', 'end_time' => '16:30']);
        }
    }
}
