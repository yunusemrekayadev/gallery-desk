<?php

namespace Database\Factories;

use App\Models\Artwork;
use App\Models\Exhibition;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Artwork> */
class ArtworkFactory extends Factory
{
    public function definition(): array
    {
        return [
            'exhibition_id' => Exhibition::factory(),
            'artist' => fake()->name(),
            'title_en' => fake()->words(2, true),
            'title_tr' => 'Deneme eseri',
            'medium_en' => 'Stoneware',
            'medium_tr' => 'Seramik',
            'year' => 2026,
            'dimensions' => '45 × 30 cm',
            'position' => 0,
        ];
    }
}
