<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubscriptionPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing course assignments first
        DB::table('subscription_plan_courses')->delete();
        
        // Only delete subscription plans if no active subscriptions exist
        $hasActiveSubscriptions = DB::table('user_subscriptions')
            ->where('status', 'active')
            ->exists();
            
        if (!$hasActiveSubscriptions) {
            // Safe to delete plans if no active subscriptions
            SubscriptionPlan::where('id', '>', 0)->delete();
            $this->command->info('Cleared existing subscription plans.');
        } else {
            $this->command->info('Skipping plan deletion due to existing active subscriptions.');
        }
        
        $plans = [
            [
                'name' => '3 Month Access',
                'slug' => '3-month-access',
                'description' => 'Get access to selected popular courses for 3 months. Perfect for focused learning.',
                'price' => 2999.00,
                'discount_price' => null,
                'duration_months' => 3,
                'is_lifetime' => false,
                'features' => [
                    'Access to 5 popular courses',
                    'Download course materials',
                    'Certificate of completion',
                    'Community access',
                    '24/7 support'
                ],
                'is_active' => true,
                'is_featured' => false,
                'sort_order' => 1,
                'course_assignment' => 'selected', // Will assign first 5 courses
            ],
            [
                'name' => '6 Month Access',
                'slug' => '6-month-access',
                'description' => 'Extended learning period with access to more courses for 6 months.',
                'price' => 4999.00,
                'discount_price' => 4499.00,
                'duration_months' => 6,
                'is_lifetime' => false,
                'features' => [
                    'Access to 10+ selected courses',
                    'Download course materials',
                    'Certificate of completion',
                    'Community access',
                    '24/7 support',
                    'Priority support'
                ],
                'is_active' => true,
                'is_featured' => true,
                'sort_order' => 2,
                'course_assignment' => 'selected', // Will assign first 10 courses
            ],
            [
                'name' => '12 Month Access',
                'slug' => '12-month-access',
                'description' => 'Full year access to all available courses. Best value for comprehensive learning.',
                'price' => 7999.00,
                'discount_price' => 6999.00,
                'duration_months' => 12,
                'is_lifetime' => false,
                'features' => [
                    'Access to all courses',
                    'Download course materials',
                    'Certificate of completion',
                    'Community access',
                    '24/7 support',
                    'Priority support',
                    'One-on-one mentoring session'
                ],
                'is_active' => true,
                'is_featured' => false,
                'sort_order' => 3,
                'course_assignment' => 'all', // All courses access
            ],
            [
                'name' => 'Lifetime Access',
                'slug' => 'lifetime-access',
                'description' => 'Unlimited access to all current and future courses. One-time payment.',
                'price' => 15999.00,
                'discount_price' => 12999.00,
                'duration_months' => null,
                'is_lifetime' => true,
                'features' => [
                    'Lifetime access to all courses',
                    'Access to future courses',
                    'Download course materials',
                    'Certificate of completion',
                    'Community access',
                    '24/7 support',
                    'Priority support',
                    'Monthly mentoring sessions',
                    'Exclusive webinars'
                ],
                'is_active' => true,
                'is_featured' => false,
                'sort_order' => 4,
                'course_assignment' => 'all', // All courses access
            ],
        ];

        // Get available courses for assignment
        $courses = Course::where('is_active', 1)->get();
        
        if ($courses->isEmpty()) {
            $this->command->info('No active courses found. Subscription plans created without course assignments.');
        }

        foreach ($plans as $planData) {
            $courseAssignment = $planData['course_assignment'];
            unset($planData['course_assignment']); // Remove this key before creating the plan
            
            // Check if plan already exists
            $existingPlan = SubscriptionPlan::where('slug', $planData['slug'])->first();
            
            if ($existingPlan) {
                $this->command->info("Plan '{$planData['name']}' already exists, skipping creation.");
                $plan = $existingPlan;
            } else {
                // Create the subscription plan
                $plan = SubscriptionPlan::create($planData);
                $this->command->info("Created plan: {$plan->name}");
            }
            
            // Assign courses based on the assignment type
            if (!$courses->isEmpty() && $courseAssignment === 'selected') {
                $coursesToAssign = collect();
                
                if ($plan->name === '3 Month Access') {
                    // Assign first 5 courses to 3-month plan
                    $coursesToAssign = $courses->take(5);
                } elseif ($plan->name === '6 Month Access') {
                    // Assign first 10 courses to 6-month plan
                    $coursesToAssign = $courses->take(10);
                }
                
                if ($coursesToAssign->isNotEmpty()) {
                    $plan->courses()->attach($coursesToAssign->pluck('id'));
                    $this->command->info("Assigned {$coursesToAssign->count()} courses to {$plan->name}");
                }
            } elseif ($courseAssignment === 'all') {
                // For 'all' courses plans, we don't assign specific courses
                // This means they will have access to all courses by default
                $this->command->info("{$plan->name} configured for all courses access");
            }
        }
        
        $this->command->info('Subscription plans seeded successfully!');
        $this->command->info('- Plans with "all courses" access: 2 (12 Month Access, Lifetime Access)');
        $this->command->info('- Plans with selected courses: 2 (3 Month Access, 6 Month Access)');
    }
}
