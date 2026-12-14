<?php

namespace Database\Factories;

use App\Models\LeadershipCategory;
use App\Models\LeadershipOfficer;
use App\Models\LeadershipTerm;
use App\Models\OfficerProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LeadershipOfficer>
 */
class LeadershipOfficerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'officer_profile_id' => OfficerProfile::factory(),
            'leadership_term_id' => LeadershipTerm::factory(),
            'leadership_category_id' => LeadershipCategory::factory(),
            'parent_id' => null,
            'position' => fake()->jobTitle(),
            'region' => null,
            'sort_order' => 0,
            'is_visible' => true,
        ];
    }
}
