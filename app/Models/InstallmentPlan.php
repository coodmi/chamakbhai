<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class InstallmentPlan extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'installment_amount' => 'decimal:2',
        'final_installment_amount' => 'decimal:2',
        'start_date' => 'date',
    ];

    // Relationships
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function installmentPayments()
    {
        return $this->hasMany(InstallmentPayment::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('installment_plans.status', 'active');
    }

    public function scopeOverdue($query)
    {
        return $query->where('installment_plans.status', 'overdue');
    }

    public function scopeCompleted($query)
    {
        return $query->where('installment_plans.status', 'completed');
    }

    // Accessors
    public function getProgressPercentageAttribute()
    {
        if ($this->total_installments == 0) {
            return 0;
        }
        return round(($this->paid_installments / $this->total_installments) * 100, 2);
    }

    public function getNextPaymentAttribute()
    {
        return $this->installmentPayments()
            ->where('installment_payments.status', 'pending')
            ->orderBy('due_date')
            ->first();
    }

    public function getOverduePaymentsAttribute()
    {
        return $this->installmentPayments()
            ->where('installment_payments.status', 'overdue')
            ->orderBy('due_date')
            ->get();
    }

    public function getUpcomingPaymentsAttribute()
    {
        return $this->installmentPayments()
            ->where('installment_payments.status', 'pending')
            ->where('due_date', '>', Carbon::now())
            ->orderBy('due_date')
            ->limit(3)
            ->get();
    }

    // Methods
    public function createPaymentSchedule()
    {
        $this->installmentPayments()->delete(); // Clear existing schedule

        $currentDate = $this->start_date;

        for ($i = 1; $i <= $this->total_installments; $i++) {
            // Use final installment amount for the last payment to handle rounding
            $amount = ($i === $this->total_installments && $this->final_installment_amount)
                ? $this->final_installment_amount
                : $this->installment_amount;

            InstallmentPayment::create([
                'installment_plan_id' => $this->id,
                'installment_number' => $i,
                'amount' => $amount,
                'due_date' => $currentDate,
                'status' => 'pending',
            ]);

            // Calculate next due date based on frequency
            $currentDate = $this->getNextDueDate($currentDate);
        }

        // Verify total amounts match
        $totalScheduledAmount = $this->installmentPayments()->sum('amount');
        if (abs($totalScheduledAmount - $this->total_amount) > 0.01) {
            // If there's still a discrepancy, adjust the final payment
            $lastPayment = $this->installmentPayments()->orderBy('installment_number', 'desc')->first();
            if ($lastPayment) {
                $adjustment = $this->total_amount - ($totalScheduledAmount - $lastPayment->amount);
                $lastPayment->update(['amount' => $adjustment]);
            }
        }
    }

    private function getNextDueDate($currentDate)
    {
        $date = Carbon::parse($currentDate);
        
        switch ($this->frequency) {
            case 'weekly':
                return $date->addWeek();
            case 'bi-weekly':
                return $date->addWeeks(2);
            case 'monthly':
            default:
                return $date->addMonth();
        }
    }

    public function updateStatus()
    {
        if ($this->paid_installments >= $this->total_installments) {
            $this->update(['status' => 'completed']);
        } elseif ($this->hasOverduePayments()) {
            $this->update(['status' => 'overdue']);
        } else {
            $this->update(['status' => 'active']);
        }
    }

    public function hasOverduePayments()
    {
        return $this->installmentPayments()
            ->where('installment_payments.status', 'pending')
            ->where('due_date', '<', Carbon::now())
            ->exists();
    }

    public function markPaymentAsPaid($installmentPaymentId, $transactionId = null, $paymentMethod = null)
    {
        $payment = $this->installmentPayments()->find($installmentPaymentId);
        
        if ($payment && $payment->status === 'pending') {
            $payment->update([
                'status' => 'paid',
                'paid_date' => Carbon::now(),
                'paid_amount' => $payment->amount,
                'transaction_id' => $transactionId,
                'payment_method' => $paymentMethod,
            ]);
            
            $this->increment('paid_installments');
            $this->increment('paid_amount', $payment->amount);
            $this->decrement('remaining_amount', $payment->amount);
            
            $this->updateStatus();
            
            return true;
        }
        
        return false;
    }
}
