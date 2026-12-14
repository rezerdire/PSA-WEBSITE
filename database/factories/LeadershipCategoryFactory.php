<?php

namespace Database\Factories;

use App\Models\LeadershipCategory;
use App\Models\LeadershipTerm;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LeadershipCategory>
 */
class LeadershipCategoryFactory extends Factory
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
            'name' => fake()->jobTitle(),
            'sort_order' => 0,
        ];
    }
}
