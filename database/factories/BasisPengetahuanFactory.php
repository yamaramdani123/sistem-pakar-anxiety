<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BasisPengetahuanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'gejala_id' => \App\Models\Gejala::factory(),
            'gangguan_id' => \App\Models\Gangguan::factory(),
            'nilai_cf_pakar' => $this->faker->randomFloat(2, 0.1, 1),
        ];
    }
}
