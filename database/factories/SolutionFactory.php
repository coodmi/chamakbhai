<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Solution>
 */
class SolutionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->name;

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'short_description' => fake()->sentence,
            'logo' => fake()->imageUrl(),
            'back_link' => "#",
        ];
    }
}
