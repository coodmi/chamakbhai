<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CourseBundle extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'discount_price',
        'is_active',
        'is_featured',
        'sort_order',
        'created_by',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($bundle) {
            if (empty($bundle->slug)) {
                $bundle->slug = Str::slug($bundle->name);
            }
        });

        static::updating(function ($bundle) {
            if ($bundle->isDirty('name') && empty($bundle->slug)) {
                $bundle->slug = Str::slug($bundle->name);
            }
        });
    }

    /**
     * Get the courses that belong to this bundle.
     */
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_bundle_courses')
                    ->withPivot('sort_order')
                    ->orderBy('course_bundle_courses.sort_order');
    }

    /**
     * Get the user who created this bundle.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the students who have purchased this bundle.
     * This relationship works through the student_courses table using the bundle_id field.
     */
    public function students()
    {
        return $this->belongsToMany(Student::class, 'student_courses', 'bundle_id', 'student_id')
                    ->whereNotNull('student_courses.bundle_id')
                    ->distinct();
    }

    /**
     * Get the FAQs for this bundle.
     */
    public function faqs()
    {
        return $this->hasMany(BundleFaq::class, 'course_bundle_id')->ordered();
    }

    /**
     * Get the feature points for this bundle.
     */
    public function featurePoints()
    {
        return $this->hasMany(BundleFeaturePoint::class, 'course_bundle_id')->ordered();
    }

    /**
     * Scope to get only active bundles.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get bundles ordered by sort_order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Get the effective price (discount price if available, otherwise regular price).
     */
    public function getEffectivePriceAttribute()
    {
        return $this->discount_price ?? $this->price;
    }

    /**
     * Get formatted effective price.
     */
    public function getFormattedEffectivePriceAttribute()
    {
        return '৳' . number_format((float)$this->getEffectivePriceAttribute(), 0);
    }

    /**
     * Get formatted regular price.
     */
    public function getFormattedPriceAttribute()
    {
        return '৳' . number_format((float)$this->price, 0);
    }

    /**
     * Check if bundle has discount.
     */
    public function getHasDiscountAttribute()
    {
        return !is_null($this->discount_price) && $this->discount_price < $this->price;
    }

    /**
     * Get discount percentage.
     */
    public function getDiscountPercentageAttribute()
    {
        if (!$this->getHasDiscountAttribute()) {
            return 0;
        }

        return round(((float)($this->price - $this->discount_price) / (float)$this->price) * 100);
    }

    /**
     * Get total original price of all courses in bundle.
     */
    public function getTotalOriginalPriceAttribute()
    {
        return $this->courses->sum('price');
    }

    /**
     * Get savings amount compared to individual course purchases.
     */
    public function getSavingsAmountAttribute()
    {
        return $this->getTotalOriginalPriceAttribute() - $this->getEffectivePriceAttribute();
    }

    /**
     * Get savings percentage compared to individual course purchases.
     */
    public function getSavingsPercentageAttribute()
    {
        $totalOriginal = $this->getTotalOriginalPriceAttribute();
        if ($totalOriginal <= 0) {
            return 0;
        }

        return round(($this->getSavingsAmountAttribute() / $totalOriginal) * 100);
    }
}
