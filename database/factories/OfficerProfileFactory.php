<?php

namespace Database\Factories;

use App\Models\OfficerProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OfficerProfile>
 */
class OfficerProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'full_name' => fake()->name(),
            'credentials' => fake()->optional()->randomElement(['MD', 'MD, FPCP', 'MD, DPBA']),
            'specialization' => fake()->optional()->jobTitle(),
            'affiliation' => fake()->optional()->company(),
            'biography' => fake()->optional()->paragraph(),
            'education_and_training' => [],
            'professional_experience' => [],
            'certifications' => [],
            'awards' => [],
            'publications' => [],
            'memberships' => [],
            'photo_path' => null,
            'cv_path' => null,
            'is_visible' => true,
            'cv_is_visible' => false,
        ];
    }
}
