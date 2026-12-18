<?php

namespace Database\Factories;

use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Member> */
class MemberFactory extends Factory
{
    protected $model = Member::class;

    public function definition(): array
    {
        return [
            'member_id_no' => fake()->unique()->numerify('PSA########'),
            'first_name' => fake()->firstName(),
            'middle_name' => fake()->optional()->lastName(),
            'last_name' => fake()->lastName(),
            'prc_license_no' => fake()->numerify('########'),
            'official_email' => fake()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'membership_status' => 'active',
            'profile_version' => 1,
        ];
    }
}
