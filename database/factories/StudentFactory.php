<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->name();
        return [
            'name' => $name,
            'slug' => \Illuminate\Support\Str::slug($name) . '-' . $this->faker->unique()->numberBetween(1000, 9999),
            'gender' => $this->faker->optional(0.8)->randomElement(['male', 'female']),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => bcrypt('password'),
            'phone' => $this->faker->unique()->numerify('01#########'),
            'address' => $this->faker->optional(0.7)->address(),
            'qualification' => $this->faker->optional(0.6)->randomElement(['SSC', 'HSC', 'Bachelor', 'Masters', 'PhD']),
            'country' => $this->faker->optional(0.5)->country(),
            'avatar' => $this->faker->optional(0.3)->imageUrl(200, 200, 'people'),
            'is_active' => true,
            'remember_token' => \Illuminate\Support\Str::random(10),
            'verified_at' => $this->faker->optional(0.7)->dateTimeBetween('-1 year', 'now'),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
