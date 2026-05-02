<?php

namespace Database\Factories;

use App\Models\UserSubscription;
use App\Models\Student;
use App\Models\SubscriptionPlan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserSubscription>
 */
class UserSubscriptionFactory extends Factory
{
    protected $model = UserSubscription::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $isLifetime = $this->faker->boolean(20); // 20% chance of lifetime subscription
        $startsAt = $this->faker->dateTimeBetween('-1 month', 'now');
        $expiresAt = $isLifetime ? null : $this->faker->dateTimeBetween('now', '+1 year');

        return [
            'student_id' => Student::factory(),
            'subscription_plan_id' => SubscriptionPlan::factory(),
            'paid_amount' => $this->faker->randomFloat(2, 500, 15000),
            'payment_method' => $this->faker->randomElement(['stripe', 'paypal', 'bank_transfer']),
            'transaction_id' => 'txn_' . $this->faker->unique()->regexify('[A-Za-z0-9]{12}'),
            'status' => 'active',
            'starts_at' => $startsAt,
            'expires_at' => $expiresAt,
            'is_lifetime' => $isLifetime,
            'cancelled_at' => null,
            'cancellation_reason' => null,
        ];
    }

    /**
     * Indicate that the subscription is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
            'starts_at' => now()->subDays($this->faker->numberBetween(1, 30)),
            'expires_at' => $attributes['is_lifetime'] ? null : now()->addMonths($this->faker->numberBetween(1, 12)),
        ]);
    }

    /**
     * Indicate that the subscription is expired.
     */
    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'expired',
            'starts_at' => now()->subMonths($this->faker->numberBetween(6, 24)),
            'expires_at' => now()->subDays($this->faker->numberBetween(1, 180)),
            'is_lifetime' => false,
        ]);
    }

    /**
     * Indicate that the subscription is cancelled.
     */
    public function cancelled(): static
    {
        $cancelledAt = $this->faker->dateTimeBetween('-6 months', 'now');
        
        return $this->state(fn (array $attributes) => [
            'status' => 'cancelled',
            'cancelled_at' => $cancelledAt,
            'cancellation_reason' => $this->faker->randomElement([
                'User requested cancellation',
                'Payment failed',
                'Billing dispute',
                'Account closure',
            ]),
        ]);
    }

    /**
     * Indicate that the subscription is lifetime.
     */
    public function lifetime(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_lifetime' => true,
            'expires_at' => null,
            'subscription_plan_id' => SubscriptionPlan::factory()->lifetime(),
        ]);
    }

    /**
     * Create a subscription expiring soon.
     */
    public function expiringSoon(int $days = 7): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
            'is_lifetime' => false,
            'expires_at' => now()->addDays($this->faker->numberBetween(1, $days)),
        ]);
    }

    /**
     * Create a subscription for a specific student.
     */
    public function forStudent(Student $student): static
    {
        return $this->state(fn (array $attributes) => [
            'student_id' => $student->id,
        ]);
    }

    /**
     * Create a subscription for a specific plan.
     */
    public function forPlan(SubscriptionPlan $plan): static
    {
        return $this->state(fn (array $attributes) => [
            'subscription_plan_id' => $plan->id,
            'is_lifetime' => $plan->is_lifetime,
            'expires_at' => $plan->is_lifetime ? null : now()->addMonths($plan->duration_months ?? 6),
        ]);
    }
}