<?php

namespace Database\Seeders;

use App\Models\Ekskul;
use Illuminate\Database\Seeder;

class EkskulSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Futsal', 'description' => 'Ekskul futsal untuk yang suka sepak bola dalam ruangan', 'capacity' => 20],
            ['name' => 'Basket', 'description' => 'Pengembangan skill bola basket', 'capacity' => 20],
            ['name' => 'Badminton', 'description' => 'Latihan dan kompetisi bulutangkis', 'capacity' => 30],
            ['name' => 'Dance', 'description' => 'Ekskul tari dan koreografi', 'capacity' => 25],
            ['name' => 'Modelling', 'description' => 'Pelatihan modelling dan catwalk', 'capacity' => 15],
            ['name' => 'Desain Grafis', 'description' => 'Dasar-dasar desain grafis dan software', 'capacity' => 20],
            ['name' => 'Voli', 'description' => 'Latihan bola voli', 'capacity' => 20],
            ['name' => 'Vocal', 'description' => 'Pelatihan vokal dan paduan suara', 'capacity' => 25],
        ];

        foreach ($items as $item) {
            Ekskul::updateOrCreate(
                ['name' => $item['name']],
                ['description' => $item['description'], 'capacity' => $item['capacity']]
            );
        }
    }
}
