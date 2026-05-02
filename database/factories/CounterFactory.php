<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Counter;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Counter>
 */
class CounterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = Counter::class;

    public function definition(): array
    {
        return [
            'title' => fake()->name,
            'slug' => Str::slug(fake()->name),
            'value' => fake()->numberBetween(100, 1000),
        ];
    }
}
