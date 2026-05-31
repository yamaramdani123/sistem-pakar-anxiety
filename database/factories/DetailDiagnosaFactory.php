<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DetailDiagnosaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'diagnosa_id' => \App\Models\Diagnosa::factory(),
            'gejala_id' => \App\Models\Gejala::factory(),
            'jawaban_user' => $this->faker->randomElement([0, 0.4, 0.7, 1]),
            'nilai_cf_user' => $this->faker->randomFloat(2, 0, 1),
            'nilai_hasil' => $this->faker->randomFloat(2, 0, 1),
        ];
    }
}
