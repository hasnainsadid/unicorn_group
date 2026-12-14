<?php

namespace Database\Factories;

use App\Models\NewsEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<NewsEvent>
 */
class NewsEventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(5),
            'slug' => fake()->unique()->slug(),
            'type' => fake()->randomElement(['news', 'event']),
            'summary' => fake()->sentence(),
            'body' => fake()->paragraphs(3, true),
            'image' => null,
            'event_date' => null,
            'published_at' => now()->subDay(),
            'is_published' => true,
        ];
    }
}
