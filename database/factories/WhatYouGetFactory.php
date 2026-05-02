<?php

namespace Database\Factories;

use App\Models\WhatYouGet;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class WhatYouGetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = WhatYouGet::class;
    
    public function definition(): array
    {
        return [
            'title' => fake()->name,
            'slug' => Str::slug(fake()->name),
            'logo' => fake()->imageUrl()
        ];
    }
}
