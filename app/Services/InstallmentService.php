<?php

namespace App\Services;

use App\Models\InstallmentPlan;
use App\Models\InstallmentPayment;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Exception;

class InstallmentService
{
    /**
     * Calculate installment amounts with proper rounding
     */
    public function calculateInstallmentAmounts(float $totalAmount, int $totalInstallments = 2): array
    {
        // Use floor to round down to avoid overpayment, remainder goes to final installment
        $baseInstallmentAmount = floor(($totalAmount / $totalInstallments) * 100) / 100;
        $remainder = $totalAmount - ($baseInstallmentAmount * $totalInstallments);
        $finalInstallmentAmount = $baseInstallmentAmount + $remainder;

        $amounts = [];
        for ($i = 1; $i <= $totalInstallments; $i++) {
            $amounts[] = ($i === $totalInstallments) ? $finalInstallmentAmount : $baseInstallmentAmount;
        }

        return [
            'amounts' => $amounts,
            'base_amount' => $baseInstallmentAmount,
            'final_amount' => $finalInstallmentAmount,
            'total_calculated' => array_sum($amounts),
        ];
    }

    /**
     * Create an installment plan for an order
     */
    public function createInstallmentPlan(Order $order, int $totalInstallments = 2, string $frequency = 'monthly', $startDate = null): InstallmentPlan
    {
        if ($order->payment_type !== 'installment') {
            throw new Exception('Order must be of installment payment type.');
        }

        // Check if installment plan already exists for this order
        if ($order->installmentPlan) {
            throw new Exception('Installment plan already exists for this order.');
        }

        // Validate that the course type is live - installments only for live courses
        $course = \App\Models\Course::find($order->course_id);
        if (!$course) {
            throw new Exception('Course not found for this order.');
        }
        
        if (($course->type ?? 'recorded') !== 'live') {
            throw new Exception('Installment payments are only available for live courses.');
        }

        $student = \App\Models\Student::where('email', $order->email)->first();
        if (!$student) {
            throw new Exception('Student not found for this order.');
        }

        // Validate installment parameters
        if ($totalInstallments < 2 || $totalInstallments > 12) {
            throw new Exception('Total installments must be between 2 and 12.');
        }

        if (!in_array($frequency, ['weekly', 'bi-weekly', 'monthly'])) {
            throw new Exception('Invalid frequency. Must be weekly, bi-weekly, or monthly.');
        }

        // Calculate installment amounts
        $calculation = $this->calculateInstallmentAmounts($order->amount, $totalInstallments);

        DB::beginTransaction();
        try {
            $installmentPlan = InstallmentPlan::create([
                'order_id' => $order->id,
                'student_id' => $student->id,
                'course_id' => $order->course_id,
                'total_amount' => $order->amount,
                'remaining_amount' => $order->amount,
                'total_installments' => $totalInstallments,
                'installment_amount' => $calculation['base_amount'],
                'final_installment_amount' => $calculation['final_amount'],
                'start_date' => $startDate ?? now(),
                'frequency' => $frequency,
                'status' => 'active',
            ]);

            // Create payment schedule
            $this->createPaymentSchedule($installmentPlan, $calculation['amounts']);

            DB::commit();
            return $installmentPlan;

        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Create payment schedule for an installment plan
     */
    public function createPaymentSchedule(InstallmentPlan $installmentPlan, array $amounts = null): void
    {
        // Clear existing schedule
        $installmentPlan->installmentPayments()->delete();

        // Use provided amounts or calculate them
        if (!$amounts) {
            $calculation = $this->calculateInstallmentAmounts(
                $installmentPlan->total_amount, 
                $installmentPlan->total_installments
            );
            $amounts = $calculation['amounts'];
        }

        $currentDate = $installmentPlan->start_date;

        for ($i = 0; $i < $installmentPlan->total_installments; $i++) {
            InstallmentPayment::create([
                'installment_plan_id' => $installmentPlan->id,
                'installment_number' => $i + 1,
                'amount' => $amounts[$i],
                'due_date' => $currentDate,
                'status' => 'pending',
            ]);

            // Calculate next due date
            $currentDate = $this->getNextDueDate($currentDate, $installmentPlan->frequency);
        }

        // Verify total amounts match
        $totalScheduledAmount = $installmentPlan->installmentPayments()->sum('amount');
        if (abs($totalScheduledAmount - $installmentPlan->total_amount) > 0.01) {
            throw new Exception('Installment calculation error: Total scheduled amount does not match plan total.');
        }
    }

    /**
     * Calculate next due date based on frequency
     */
    private function getNextDueDate($currentDate, string $frequency): Carbon
    {
        $date = Carbon::parse($currentDate);

        switch ($frequency) {
            case 'weekly':
                return $date->addWeek();
            case 'bi-weekly':
                return $date->addWeeks(2);
            case 'monthly':
            default:
                return $date->addMonth();
        }
    }

    /**
     * Process installment payment
     */
    public function processPayment(InstallmentPayment $payment, float $paidAmount, string $transactionId = null, string $paymentMethod = null): bool
    {
        if (!$payment->canBePaid()) {
            throw new Exception('This payment cannot be processed.');
        }

        DB::beginTransaction();
        try {
            $payment->markAsPaid($transactionId, $paymentMethod, $paidAmount);
            
            // Update installment plan status
            $payment->installmentPlan->updateStatus();

            DB::commit();
            return true;

        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Get installment summary for display
     */
    public function getInstallmentSummary(float $totalAmount, int $totalInstallments = 2): array
    {
        $calculation = $this->calculateInstallmentAmounts($totalAmount, $totalInstallments);

        return [
            'total_amount' => $totalAmount,
            'total_installments' => $totalInstallments,
            'installment_amounts' => $calculation['amounts'],
            'first_payment' => $calculation['amounts'][0],
            'remaining_payments' => array_slice($calculation['amounts'], 1),
            'payment_schedule' => $this->generatePaymentSchedulePreview($calculation['amounts']),
        ];
    }

    /**
     * Generate payment schedule preview
     */
    private function generatePaymentSchedulePreview(array $amounts, string $frequency = 'monthly'): array
    {
        $schedule = [];
        $currentDate = now();

        foreach ($amounts as $index => $amount) {
            $schedule[] = [
                'installment_number' => $index + 1,
                'amount' => $amount,
                'due_date' => $currentDate->copy(),
                'is_first_payment' => $index === 0,
            ];

            if ($index < count($amounts) - 1) {
                $currentDate = $this->getNextDueDate($currentDate, $frequency);
            }
        }

        return $schedule;
    }

    /**
     * Check for overdue payments and update statuses
     */
    public function updateOverduePayments(): int
    {
        $overdueCount = 0;

        $overduePayments = InstallmentPayment::where('status', 'pending')
            ->where('due_date', '<', Carbon::today())
            ->get();

        foreach ($overduePayments as $payment) {
            if ($payment->markAsOverdue()) {
                $overdueCount++;
            }
        }

        return $overdueCount;
    }

    /**
     * Get analytics for installment plans
     */
    public function getAnalytics(): array
    {
        $totalPlans = InstallmentPlan::count();
        $activePlans = InstallmentPlan::where('status', 'active')->count();
        $completedPlans = InstallmentPlan::where('status', 'completed')->count();
        $overduePlans = InstallmentPlan::where('status', 'overdue')->count();

        $totalAmount = InstallmentPlan::sum('total_amount');
        $paidAmount = InstallmentPlan::sum('paid_amount');
        $remainingAmount = InstallmentPlan::sum('remaining_amount');

        $overduePayments = InstallmentPayment::where('status', 'overdue')->count();
        $upcomingPayments = InstallmentPayment::where('status', 'pending')
            ->where('due_date', '>=', Carbon::today())
            ->where('due_date', '<=', Carbon::today()->addDays(30))
            ->count();

        return [
            'total_plans' => $totalPlans,
            'active_plans' => $activePlans,
            'completed_plans' => $completedPlans,
            'overdue_plans' => $overduePlans,
            'total_amount' => $totalAmount,
            'paid_amount' => $paidAmount,
            'remaining_amount' => $remainingAmount,
            'overdue_payments' => $overduePayments,
            'upcoming_payments' => $upcomingPayments,
            'completion_rate' => $totalPlans > 0 ? round(($completedPlans / $totalPlans) * 100, 2) : 0,
            'collection_rate' => $totalAmount > 0 ? round(($paidAmount / $totalAmount) * 100, 2) : 0,
        ];
    }
}
