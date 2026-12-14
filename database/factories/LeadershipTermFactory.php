<?php

namespace Database\Factories;

use App\Models\LeadershipTerm;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LeadershipTerm>
 */
class LeadershipTermFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => (string) fake()->year(),
            'starts_at' => fake()->date(),
            'ends_at' => fake()->date(),
            'status' => 'draft',
            'published_at' => null,
        ];
    }
}
