<?php

namespace Database\Factories;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SubscriptionPlan>
 */
class SubscriptionPlanFactory extends Factory
{
    protected $model = SubscriptionPlan::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->randomElement([
            '1 Month Access',
            '3 Month Access', 
            '6 Month Access',
            '12 Month Access',
            'Lifetime Access'
        ]) . ' ' . $this->faker->unique()->numberBetween(1000, 9999);
        
        $isLifetime = str_contains($name, 'Lifetime');
        $durationMonths = $isLifetime ? null : (int) filter_var($name, FILTER_SANITIZE_NUMBER_INT);
        
        // Set default duration if extraction failed
        if (!$isLifetime && (!$durationMonths || $durationMonths <= 0)) {
            $durationMonths = $this->faker->randomElement([1, 3, 6, 12]);
        }
        
        $price = $this->faker->randomFloat(2, 500, 15000);
        $hasDiscount = $this->faker->boolean(30); // 30% chance of having discount
        
        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => $this->faker->paragraph(),
            'price' => $price,
            'discount_price' => $hasDiscount ? $price * 0.8 : null,
            'duration_months' => $durationMonths,
            'is_lifetime' => $isLifetime,
            'features' => $this->faker->randomElements([
                'Access to courses',
                'Download course materials',
                'Certificate of completion',
                'Community access',
                '24/7 support',
                'Priority support',
                'One-on-one mentoring',
                'Offline access',
                'Mobile app access',
                'Progress tracking'
            ], $this->faker->numberBetween(3, 6)),
            'is_active' => $this->faker->boolean(90), // 90% chance of being active
            'is_featured' => $this->faker->boolean(20), // 20% chance of being featured
            'sort_order' => $this->faker->numberBetween(1, 10),
        ];
    }

    /**
     * Indicate that the plan is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    /**
     * Indicate that the plan is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Indicate that the plan is featured.
     */
    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    /**
     * Indicate that the plan is a lifetime plan.
     */
    public function lifetime(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Lifetime Access',
            'slug' => 'lifetime-access',
            'is_lifetime' => true,
            'duration_months' => null,
            'price' => $this->faker->randomFloat(2, 10000, 25000),
        ]);
    }

    /**
     * Create a plan with specific duration.
     */
    public function duration(int $months): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => "{$months} Month Access",
            'slug' => "{$months}-month-access",
            'duration_months' => $months,
            'is_lifetime' => false,
        ]);
    }

    /**
     * Create a plan with discount.
     */
    public function withDiscount(float $discountPercentage = 20): static
    {
        return $this->state(function (array $attributes) use ($discountPercentage) {
            $originalPrice = $attributes['price'] ?? 1000;
            $discountAmount = $originalPrice * ($discountPercentage / 100);
            
            return [
                'discount_price' => $originalPrice - $discountAmount,
            ];
        });
    }
}