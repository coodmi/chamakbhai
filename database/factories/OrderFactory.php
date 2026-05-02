<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'address' => $this->faker->address(),
            'amount' => $this->faker->numberBetween(1000, 10000),
            'ssl_amount' => function (array $attributes) {
                return $attributes['amount'] * 0.025; // 2.5% SSL fee
            },
            'currency' => 'BDT',
            'transaction_id' => 'TXN_' . $this->faker->unique()->randomNumber(8),
            'status' => $this->faker->randomElement(['Pending', 'Processing', 'Complete']),
            'course_id' => Course::factory(),
            'user_id' => null,
            'payment_type' => 'full',
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    /**
     * Indicate that the order is for installment payment.
     */
    public function installment(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_type' => 'installment',
        ]);
    }

    /**
     * Indicate that the order is pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'Pending',
        ]);
    }

    /**
     * Indicate that the order is processing.
     */
    public function processing(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'Processing',
        ]);
    }

    /**
     * Indicate that the order is complete.
     */
    public function complete(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'Complete',
        ]);
    }
}
