<?php

namespace Database\Factories;

use App\Models\Perpustakaan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Buku>
 */
class BukuFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'perpustakaan_id' => Perpustakaan::factory(),
            'judul' => $this->faker->sentence(3),
            'penulis' => $this->faker->name(),
            'tahun_terbit' => $this->faker->year(),
        ];
    }
}
