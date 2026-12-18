<?php

namespace Database\Factories;

use App\Models\MembershipType;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<MembershipType> */
class MembershipTypeFactory extends Factory
{
    protected $model = MembershipType::class;

    public function definition(): array
    {
        return ['name' => fake()->unique()->jobTitle(), 'is_active' => true];
    }
}
