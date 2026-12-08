<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => 'Berita',
            'deskripsi' => 'Informasi terkini, fakta akurat, dan peristiwa terhangat yang wajib kamu tahu hari ini.',
        ];
        
    }
}
