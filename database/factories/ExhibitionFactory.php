<?php

namespace Database\Factories;

use App\Models\Exhibition;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Exhibition> */
class ExhibitionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(3),
            'title_en' => fake()->words(3, true),
            'title_tr' => 'Deneme sergisi',
            'description_en' => fake()->sentence(),
            'description_tr' => 'Birlikte sergilenen örnek eserler.',
            'venue_en' => 'South Room',
            'venue_tr' => 'Güney Salonu',
            'starts_on' => '2027-02-12',
            'ends_on' => '2027-03-12',
        ];
    }

    public function published(): static
    {
        return $this->state(['published_at' => now()]);
    }
}
