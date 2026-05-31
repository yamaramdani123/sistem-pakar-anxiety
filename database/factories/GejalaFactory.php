<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class GejalaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode_gejala' => 'G' . str_pad($this->faker->unique()->numberBetween(1, 99), 2, '0', STR_PAD_LEFT),
            'nama_gejala' => $this->faker->sentence(3),
        ];
    }
}
