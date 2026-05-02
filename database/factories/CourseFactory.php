<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->sentence(3);
        return [
            'title' => $title,
            'price' => $this->faker->numberBetween(500, 5000),
            'discount_price' => $this->faker->optional(0.3)->numberBetween(10, 50),
            'description' => $this->faker->paragraph(),
            'start_date' => $this->faker->optional(0.7)->dateTimeBetween('now', '+3 months'),
            'duration' => $this->faker->randomElement(['4 weeks', '6 weeks', '8 weeks', '12 weeks']),
            'batch_no' => $this->faker->optional(0.8)->numberBetween(1, 10),
            'schedule' => $this->faker->optional(0.6)->randomElement(['রবি, মঙ্গল (রাত ৮:০০ - ৯:৩০)', 'বুধ, শুক্র (রাত ৯:৩০ - ১১:০০)']),
            'image' => 'uploads/courses/default.jpg',
            'certificate' => $this->faker->boolean(80) ? 'Certificate Available' : 'No Certificate',
            'intro_video' => $this->faker->url() . '/embed/sample',
            'type' => $this->faker->randomElement(['1', '2']), // 1 = live, 2 = recorded
            'about' => $this->faker->paragraph(),
            'total_module' => $this->faker->numberBetween(5, 20),
            'total_class' => $this->faker->numberBetween(10, 50),
            'slug' => \Illuminate\Support\Str::slug($title),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
