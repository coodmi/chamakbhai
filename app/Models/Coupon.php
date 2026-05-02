<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'discount_type',
        'discount_value',
        'minimum_order_amount',
        'usage_limit',
        'used_count',
        'expiry_date',
        'is_active',
        'description',
        'created_by',
    ];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'minimum_order_amount' => 'decimal:2',
        'expiry_date' => 'date',
        'is_active' => 'boolean',
    ];

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function couponUsages()
    {
        return $this->hasMany(CouponUsage::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeValid($query)
    {
        return $query->active()
            ->where(function ($q) {
                $q->whereNull('expiry_date')
                  ->orWhere('expiry_date', '>=', Carbon::today());
            });
    }

    public function scopeAvailable($query)
    {
        return $query->valid()
            ->where(function ($q) {
                $q->whereNull('usage_limit')
                  ->orWhereRaw('used_count < usage_limit');
            });
    }

    // Accessors
    public function getFormattedDiscountAttribute()
    {
        if ($this->discount_type === 'percentage') {
            return $this->discount_value . '%';
        }
        return '৳' . number_format($this->discount_value, 0);
    }

    public function getIsExpiredAttribute()
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    public function getIsUsageLimitReachedAttribute()
    {
        return $this->usage_limit && $this->used_count >= $this->usage_limit;
    }

    public function getRemainingUsageAttribute()
    {
        if (!$this->usage_limit) {
            return 'Unlimited';
        }
        return max(0, $this->usage_limit - $this->used_count);
    }

    // Methods
    public function isValidForAmount($amount)
    {
        return $amount >= $this->minimum_order_amount;
    }

    public function isValidForUser($userId = null)
    {
        // Check if coupon is valid and available
        if (!$this->is_active || $this->is_expired || $this->is_usage_limit_reached) {
            return false;
        }

        // If user ID provided, check if user has already used this coupon
        if ($userId) {
            $userUsage = $this->couponUsages()->where('user_id', $userId)->count();
            if ($userUsage > 0) {
                return false; // One-time use per user
            }
        }

        return true;
    }

    public function calculateDiscount($amount)
    {
        if (!$this->isValidForAmount($amount)) {
            return 0;
        }

        if ($this->discount_type === 'percentage') {
            return ($amount * $this->discount_value) / 100;
        }

        return min($this->discount_value, $amount);
    }

    public function incrementUsage()
    {
        $this->increment('used_count');
    }

    public function canBeUsedWith($paymentType)
    {
        // Coupons cannot be used with installment payments
        return $paymentType !== 'installment';
    }
}
