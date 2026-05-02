<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class InstallmentPayment extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'due_date' => 'date',
        'paid_date' => 'date',
    ];

    // Relationships
    public function installmentPlan()
    {
        return $this->belongsTo(InstallmentPlan::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('installment_payments.status', 'pending');
    }

    public function scopePaid($query)
    {
        return $query->where('installment_payments.status', 'paid');
    }

    public function scopeOverdue($query)
    {
        return $query->where('installment_payments.status', 'overdue');
    }

    public function scopeDueToday($query)
    {
        return $query->where('due_date', Carbon::today());
    }

    public function scopeDueThisWeek($query)
    {
        return $query->whereBetween('due_date', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ]);
    }

    public function scopeDueThisMonth($query)
    {
        return $query->whereBetween('due_date', [
            Carbon::now()->startOfMonth(),
            Carbon::now()->endOfMonth()
        ]);
    }

    // Accessors
    public function getIsOverdueAttribute()
    {
        return $this->status === 'pending' && $this->due_date < Carbon::today();
    }

    public function getDaysOverdueAttribute()
    {
        if (!$this->is_overdue) {
            return 0;
        }
        return Carbon::today()->diffInDays($this->due_date);
    }

    public function getDaysUntilDueAttribute()
    {
        if ($this->status !== 'pending') {
            return null;
        }
        
        $today = Carbon::today();
        $dueDate = Carbon::parse($this->due_date);
        
        if ($dueDate < $today) {
            return 0; // Overdue
        }
        
        return $today->diffInDays($dueDate);
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => ['class' => 'badge-warning', 'text' => 'Pending'],
            'paid' => ['class' => 'badge-success', 'text' => 'Paid'],
            'overdue' => ['class' => 'badge-danger', 'text' => 'Overdue'],
            'partial' => ['class' => 'badge-info', 'text' => 'Partial'],
        ];

        return $badges[$this->status] ?? ['class' => 'badge-secondary', 'text' => 'Unknown'];
    }

    // Methods
    public function markAsOverdue()
    {
        if ($this->status === 'pending' && $this->due_date < Carbon::today()) {
            $this->update(['status' => 'overdue']);
            $this->installmentPlan->updateStatus();
            return true;
        }
        return false;
    }

    public function markAsPaid($transactionId = null, $paymentMethod = null, $paidAmount = null)
    {
        $amount = $paidAmount ?? $this->amount;
        
        $this->update([
            'status' => $amount >= $this->amount ? 'paid' : 'partial',
            'paid_date' => Carbon::now(),
            'paid_amount' => $amount,
            'transaction_id' => $transactionId,
            'payment_method' => $paymentMethod,
        ]);

        // Update installment plan
        if ($this->status === 'paid') {
            $this->installmentPlan->increment('paid_installments');
        }
        
        $this->installmentPlan->increment('paid_amount', $amount);
        $this->installmentPlan->decrement('remaining_amount', $amount);
        $this->installmentPlan->updateStatus();

        return true;
    }

    public function canBePaid()
    {
        return in_array($this->status, ['pending', 'overdue', 'partial']);
    }

    public function getRemainingAmountAttribute()
    {
        return $this->amount - $this->paid_amount;
    }
}
