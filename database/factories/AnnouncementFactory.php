<?php

namespace Database\Factories;

use App\Models\Announcement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Announcement>
 */
class AnnouncementFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(5),
            'slug' => fake()->unique()->slug(),
            'summary' => fake()->sentence(12),
            'body' => fake()->paragraphs(2, true),
            'category' => fake()->randomElement(['Society update', 'Member notice', 'Education']),
            'priority' => fake()->randomElement(['normal', 'high', 'urgent']),
            'is_featured' => false,
            'status' => 'draft',
            'sort_order' => 0,
        ];
    }
}
