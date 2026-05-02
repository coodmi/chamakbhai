<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'amount' => 'decimal:2',
        'ssl_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'original_amount' => 'decimal:2',
    ];

    // Relationships
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'email', 'email');
    }

    public function installmentPlan()
    {
        return $this->hasOne(InstallmentPlan::class);
    }

    public function couponUsage()
    {
        return $this->hasOne(CouponUsage::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    // Scopes
    public function scopeFullPayment($query)
    {
        return $query->where('payment_type', 'full');
    }

    public function scopeInstallmentPayment($query)
    {
        return $query->where('payment_type', 'installment');
    }

    public function scopeProcessing($query)
    {
        return $query->where('status', 'Processing');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'Pending');
    }

    // Accessors
    public function getIsInstallmentAttribute()
    {
        return $this->payment_type === 'installment';
    }

    public function getPaymentTypeDisplayAttribute()
    {
        return $this->payment_type === 'installment' ? 'Installment Payment' : 'Full Payment';
    }

    public function getTotalAmountAttribute()
    {
        return $this->amount + $this->ssl_amount;
    }

    // Methods
    public function createInstallmentPlan($totalInstallments, $frequency = 'monthly', $startDate = null)
    {
        $installmentService = app(\App\Services\InstallmentService::class);
        return $installmentService->createInstallmentPlan($this, $totalInstallments, $frequency, $startDate);
    }
}
