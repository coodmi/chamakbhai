<?php

namespace Database\Factories;

use App\Models\Job\Salary;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Salary>
 */
class SalaryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = Salary::class;


    public function definition(): array
    {
        $minSalary = $this->faker->numberBetween(10, 20);
        $maxSalary = $this->faker->numberBetween(30, 50);
        return [
            'salary_range' => $minSalary . ' - ' . $maxSalary . ' monthly'
        ];
    }
}