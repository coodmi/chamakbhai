<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lesson>
 */
class LessonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'course_id' => 1, // Will be overridden when creating with course
            'title' => $this->faker->sentence(2),
            'module_number' => $this->faker->numberBetween(1, 5),
            'day_number' => $this->faker->numberBetween(1, 10),
            'short_description' => $this->faker->paragraph(),
            'video' => 'https://player.vimeo.com/video/' . $this->faker->numberBetween(100000000, 999999999),
            'is_active' => true,
            'is_locked' => $this->faker->boolean(70), // 70% chance of being locked
            'duration_minutes' => $this->faker->numberBetween(15, 120),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
