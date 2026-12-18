<?php

namespace Database\Factories;

use App\Models\Chapter;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Chapter> */
class ChapterFactory extends Factory
{
    protected $model = Chapter::class;

    public function definition(): array
    {
        return ['name' => fake()->city().' Chapter', 'code' => fake()->unique()->lexify('CH-???'), 'is_active' => true];
    }
}
