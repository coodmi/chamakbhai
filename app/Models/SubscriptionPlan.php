<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SubscriptionPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'discount_price',
        'duration_months',
        'is_lifetime',
        'features',
        'is_active',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'is_lifetime' => 'boolean',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'features' => 'array',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($plan) {
            if (empty($plan->slug)) {
                $plan->slug = Str::slug($plan->name);
            }
        });

        static::updating(function ($plan) {
            if ($plan->isDirty('name') && empty($plan->slug)) {
                $plan->slug = Str::slug($plan->name);
            }
        });
    }

    /**
     * Get the courses included in this subscription plan.
     */
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'subscription_plan_courses')
                    ->withTimestamps();
    }

    /**
     * Get active courses included in this subscription plan.
     */
    public function activeCourses()
    {
        return $this->belongsToMany(Course::class, 'subscription_plan_courses')
                    ->where('courses.is_active', true)
                    ->withTimestamps();
    }

    /**
     * Get the user subscriptions for this plan.
     */
    public function userSubscriptions()
    {
        return $this->hasMany(UserSubscription::class);
    }

    /**
     * Get active user subscriptions for this plan.
     */
    public function activeSubscriptions()
    {
        return $this->hasMany(UserSubscription::class)->where('status', 'active');
    }

    /**
     * Scope to get only active plans.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get plans ordered by sort order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('price');
    }

    /**
     * Get the effective price (considering discount).
     */
    public function getEffectivePriceAttribute()
    {
        return $this->discount_price ?? $this->price;
    }

    /**
     * Check if the plan has a discount.
     */
    public function getHasDiscountAttribute()
    {
        return !is_null($this->discount_price) && $this->discount_price < $this->price;
    }

    /**
     * Get the discount percentage.
     */
    public function getDiscountPercentageAttribute()
    {
        if (!$this->has_discount) {
            return 0;
        }

        return round((($this->price - $this->discount_price) / $this->price) * 100);
    }

    /**
     * Get formatted price.
     */
    public function getFormattedPriceAttribute()
    {
        return '৳' . number_format($this->price, 0);
    }

    /**
     * Get formatted effective price.
     */
    public function getFormattedEffectivePriceAttribute()
    {
        return '৳' . number_format($this->effective_price, 0);
    }

    /**
     * Get formatted discount price.
     */
    public function getFormattedDiscountPriceAttribute()
    {
        if (!$this->discount_price) {
            return null;
        }
        return '৳' . number_format($this->discount_price, 0);
    }

    /**
     * Get the duration text.
     */
    public function getDurationTextAttribute()
    {
        if ($this->is_lifetime) {
            return 'Lifetime';
        }

        if ($this->duration_months == 1) {
            return '1 Month';
        }

        return $this->duration_months . ' Months';
    }

    /**
     * Check if this plan includes a specific course.
     */
    public function includesCourse($courseId)
    {
        // If no courses are specifically assigned, this plan includes all active courses
        if ($this->courses()->count() === 0) {
            return Course::where('id', $courseId)->where('is_active', true)->exists();
        }
        
        // Otherwise, check if the course is specifically included
        return $this->courses()->where('courses.id', $courseId)->exists();
    }

    /**
     * Check if this plan includes all courses (when no specific courses are assigned).
     */
    public function includesAllCourses()
    {
        return $this->courses()->count() === 0;
    }

    /**
     * Get the count of courses included in this plan.
     * Returns null if all courses are included.
     */
    public function getIncludedCoursesCountAttribute()
    {
        if ($this->includesAllCourses()) {
            return null; // Represents "all courses"
        }
        
        return $this->activeCourses()->count();
    }

    /**
     * Get a formatted string describing course access.
     */
    public function getCourseAccessDescriptionAttribute()
    {
        if ($this->includesAllCourses()) {
            return 'Access to all courses';
        }
        
        $count = $this->included_courses_count;
        return $count === 1 ? '1 course included' : "{$count} courses included";
    }

    /**
     * Get the count of active subscriptions for this plan.
     */
    public function getActiveSubscriptionsCountAttribute()
    {
        return $this->activeSubscriptions()->count();
    }

    /**
     * Check if this plan is an upgrade compared to another plan.
     * A plan is considered an upgrade if:
     * 1. It's a lifetime plan and the other is not
     * 2. It has longer duration than the other plan
     * 3. It has the same duration but higher effective price
     */
    public function isUpgradeFrom(SubscriptionPlan $otherPlan)
    {
        // If this is lifetime and other is not, it's an upgrade
        if ($this->is_lifetime && !$otherPlan->is_lifetime) {
            return true;
        }

        // If other is lifetime and this is not, it's not an upgrade
        if (!$this->is_lifetime && $otherPlan->is_lifetime) {
            return false;
        }

        // If both are lifetime, compare by price
        if ($this->is_lifetime && $otherPlan->is_lifetime) {
            return $this->getEffectivePriceAttribute() > $otherPlan->getEffectivePriceAttribute();
        }

        // Compare duration first (longer duration = upgrade)
        if ($this->duration_months > $otherPlan->duration_months) {
            return true;
        }

        // If same duration, compare by effective price
        if ($this->duration_months == $otherPlan->duration_months) {
            return $this->getEffectivePriceAttribute() > $otherPlan->getEffectivePriceAttribute();
        }

        // Shorter duration is not an upgrade
        return false;
    }

    /**
     * Check if this plan is a downgrade compared to another plan.
     */
    public function isDowngradeFrom(SubscriptionPlan $otherPlan)
    {
        return $otherPlan->isUpgradeFrom($this);
    }

    /**
     * Check if this plan is equivalent to another plan.
     */
    public function isEquivalentTo(SubscriptionPlan $otherPlan)
    {
        return !$this->isUpgradeFrom($otherPlan) && !$this->isDowngradeFrom($otherPlan);
    }

    /**
     * Get the plan tier value for comparison.
     * Higher values indicate higher tier plans.
     */
    public function getTierValue()
    {
        if ($this->is_lifetime) {
            // Lifetime plans get a high base value plus their price
            return 10000 + $this->getEffectivePriceAttribute();
        }

        // Regular plans: duration months * 100 + effective price
        return ($this->duration_months * 100) + $this->getEffectivePriceAttribute();
    }
}
