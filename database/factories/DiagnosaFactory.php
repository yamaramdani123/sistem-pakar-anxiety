<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DiagnosaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_user' => $this->faker->name(),
            'usia' => $this->faker->numberBetween(15, 70),
            'jenis_kelamin' => $this->faker->randomElement(['L', 'P']),
            'hasil_gangguan' => $this->faker->randomElement([
                'Gangguan Kecemasan Ringan',
                'Gangguan Kecemasan Sedang',
                'Gangguan Kecemasan Berat',
            ]),
            'nilai_cf' => $this->faker->randomFloat(2, 0.1, 0.95),
        ];
    }
}
