<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Podcast>
 */
class PodcastFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
           'user_id' => User::factory(),
            'title' => fake()->sentence(3),
            'description' => fake()->text(200),
            'image_url' => 'https://via.placeholder.com/300',
            'genre' => fake()->randomElement(['Tech', 'Santé', 'Sport', 'Culture', 'Business']),
        ];
    }
}
