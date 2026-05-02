<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class UserSubscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'subscription_plan_id',
        'paid_amount',
        'payment_method',
        'transaction_id',
        'status',
        'starts_at',
        'expires_at',
        'is_lifetime',
        'cancelled_at',
        'cancellation_reason',
    ];

    protected $casts = [
        'paid_amount' => 'decimal:2',
        'is_lifetime' => 'boolean',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    /**
     * Get the student that owns the subscription.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the subscription plan.
     */
    public function subscriptionPlan()
    {
        return $this->belongsTo(SubscriptionPlan::class);
    }

    /**
     * Scope to get only active subscriptions.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
                    ->where(function ($q) {
                        $q->where('is_lifetime', true)
                          ->orWhere('expires_at', '>', now());
                    });
    }

    /**
     * Scope to get expired subscriptions.
     */
    public function scopeExpired($query)
    {
        return $query->where('status', 'active')
                    ->where('is_lifetime', false)
                    ->where('expires_at', '<=', now());
    }

    /**
     * Scope to get subscriptions expiring soon.
     */
    public function scopeExpiringSoon($query, $days = 7)
    {
        return $query->where('status', 'active')
                    ->where('is_lifetime', false)
                    ->whereBetween('expires_at', [now(), now()->addDays($days)]);
    }

    /**
     * Check if the subscription is currently active.
     */
    public function getIsActiveAttribute()
    {
        if ($this->status !== 'active') {
            return false;
        }

        if ($this->is_lifetime) {
            return true;
        }

        return $this->expires_at && $this->expires_at->isFuture();
    }

    /**
     * Check if the subscription is expired.
     */
    public function getIsExpiredAttribute()
    {
        if ($this->status !== 'active' || $this->is_lifetime) {
            return false;
        }

        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Get days remaining until expiration.
     */
    public function getDaysRemainingAttribute()
    {
        if ($this->is_lifetime || !$this->expires_at) {
            return null;
        }

        $days = now()->diffInDays($this->expires_at, false);
        return $days > 0 ? $days : 0;
    }

    /**
     * Get formatted expiration date.
     */
    public function getFormattedExpirationAttribute()
    {
        if ($this->is_lifetime) {
            return 'Lifetime';
        }

        return $this->expires_at ? $this->expires_at->format('M d, Y') : 'N/A';
    }

    /**
     * Cancel the subscription.
     */
    public function cancel($reason = null)
    {
        $this->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancellation_reason' => $reason,
        ]);
    }

    /**
     * Expire the subscription.
     */
    public function expire()
    {
        $this->update([
            'status' => 'expired',
        ]);
    }

    /**
     * Activate the subscription.
     */
    public function activate()
    {
        $this->update([
            'status' => 'active',
            'cancelled_at' => null,
            'cancellation_reason' => null,
        ]);
    }

    /**
     * Get the subscription status badge class.
     */
    public function getStatusBadgeClassAttribute()
    {
        switch ($this->status) {
            case 'active':
                return $this->is_active ? 'badge-success' : 'badge-warning';
            case 'expired':
                return 'badge-danger';
            case 'cancelled':
                return 'badge-secondary';
            default:
                return 'badge-light';
        }
    }

    /**
     * Get the subscription status text.
     */
    public function getStatusTextAttribute()
    {
        if ($this->status === 'active' && $this->is_expired) {
            return 'Expired';
        }

        return ucfirst($this->status);
    }
}
