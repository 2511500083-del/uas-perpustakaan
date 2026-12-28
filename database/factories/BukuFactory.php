<?php

namespace Database\Factories;

use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\Factory;

class BukuFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kategori_id' => Kategori::inRandomOrder()->value('id'),
            'kode_buku' => 'BK' . fake()->unique()->numerify('#####'),
            'judul' => fake()->sentence(3),
            'tahun_terbit' => fake()->numberBetween(2000, 2025),
            'stok' => fake()->numberBetween(0, 50),
            'rak' => fake()->optional()->randomElement([
                'Rak A1',
                'Rak A2',
                'Rak B1',
                'Rak B2',
                'Rak C1',
            ]),
        ];
    }
}
