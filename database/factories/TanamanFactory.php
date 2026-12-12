<?php

namespace Database\Factories;

use App\Models\Tanaman;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tanaman>
 */
class TanamanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'gambar' => 'contoh.jpg',
            'nama_tanaman' => ucfirst(fake()->unique()->words(2, true)),
            'jenis' => fake()->randomElement(Tanaman::DAFTAR_JENIS),
            'umur' => fake()->numberBetween(1, 36),
            'lokasi_penanaman' => 'Bedeng '.fake()->randomElement(['A', 'B', 'C']).fake()->numberBetween(1, 5),
            'jenis_perawatan' => fake()->randomElement(Tanaman::DAFTAR_PERAWATAN),
        ];
    }
}
