<?php

namespace Database\Factories;

use App\Models\ChapterPresident;
use App\Models\LeadershipTerm;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ChapterPresident>
 */
class ChapterPresidentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'leadership_term_id' => LeadershipTerm::factory(),
            'region' => fake()->randomElement(['Luzon', 'Visayas', 'Mindanao']),
            'chapter_name' => fake()->city(),
            'president_name' => fake()->name(),
            'photo_path' => null,
            'is_regional_lead' => false,
            'is_published' => true,
            'sort_order' => 0,
        ];
    }
}
