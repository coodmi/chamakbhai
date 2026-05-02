<?php

namespace Database\Factories;

use App\Models\Job\Job;
use App\Models\Job\CompanyType;
use App\Models\Job\RoleCategory;
use App\Models\Recruiter;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class JobFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Job::class;

    public function definition(): array
    {
        return [
            'user_id' => Recruiter::all()->random()->id,
            'title' => $this->faker->jobTitle,
            'slug' => Str::slug($this->faker->jobTitle),
            'experience' => $this->faker->numberBetween(1, 10) . ' years',
            'salary_id' => random_int(1, 10),
            'dept_id' => random_int(1, 10),
            'company_id' => CompanyType::all()->random()->id,
            'role_id' => RoleCategory::all()->random()->id,
            'location' => $this->faker->city,
            'descriptions' => $this->faker->sentence,
            'job_descriptions' => $this->faker->paragraph,
            'logo' => fake()->imageUrl(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}