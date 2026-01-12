<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Ekskul;

class EkskulFactory extends Factory
{
    protected $model = Ekskul::class;

    public function definition()
    {
        return [
            'name' => $this->faker->words(2, true),
            'description' => $this->faker->sentence(),
            'capacity' => $this->faker->numberBetween(5, 30),
            'primary_guru_id' => null,
        ];
    }
}
