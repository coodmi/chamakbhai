<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Need;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Need>
 */
class NeedFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Need::class;

    public function definition(): array
    {
        return [
            'title' => fake()->name,
            'slug' => Str::slug(fake()->name),
            'short_description' => fake()->sentence,
            'logo' => fake()->imageUrl()
        ];
    }
}
