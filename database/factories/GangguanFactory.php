<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class GangguanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode_gangguan' => 'A' . str_pad($this->faker->unique()->numberBetween(1, 9), 2, '0', STR_PAD_LEFT),
            'nama_gangguan' => $this->faker->randomElement([
                'Gangguan Kecemasan Ringan',
                'Gangguan Kecemasan Sedang',
                'Gangguan Kecemasan Berat',
                'Gangguan Stres Ringan',
                'Gangguan Stres Sedang',
                'Gangguan Stres Berat',
            ]),
            'deskripsi' => $this->faker->paragraph(3),
            'solusi' => $this->faker->paragraph(3),
        ];
    }
}
