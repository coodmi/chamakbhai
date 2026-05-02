<?php

namespace App\Console\Commands;

use App\Models\InstallmentPayment;
use App\Models\Student;
use App\Notifications\PaymentReminderNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendPaymentReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'payment:send-reminders {--days=3 : Number of days before due date to send reminder}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send payment reminders to students for upcoming installment payments';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = $this->option('days');
        $reminderDate = Carbon::today()->addDays($days);

        $this->info("Sending payment reminders for payments due on: {$reminderDate->format('Y-m-d')}");

        // Get all pending payments due on the reminder date
        $payments = InstallmentPayment::with(['installmentPlan.student.notificationSettings', 'installmentPlan.course'])
            ->where('status', 'pending')
            ->whereDate('due_date', $reminderDate)
            ->get();

        $sentCount = 0;
        $skippedCount = 0;

        foreach ($payments as $payment) {
            $student = $payment->installmentPlan->student;

            // Check if student exists and has notification settings
            if (!$student) {
                $this->warn("Student not found for payment ID: {$payment->id}");
                $skippedCount++;
                continue;
            }

            // Get or create notification settings
            $notificationSettings = $student->getOrCreateNotificationSettings();

            // Check if payment reminders are enabled
            if (!$notificationSettings->payment_reminders) {
                $this->line("Skipping payment reminder for student {$student->name} (notifications disabled)");
                $skippedCount++;
                continue;
            }

            try {
                // Send notification
                $student->notify(new PaymentReminderNotification($payment, $days));
                $sentCount++;
                $this->line("Payment reminder sent to: {$student->email}");

                // Log the reminder
                Log::info("Payment reminder sent", [
                    'student_id' => $student->id,
                    'payment_id' => $payment->id,
                    'amount' => $payment->amount,
                    'due_date' => $payment->due_date,
                    'days_before' => $days
                ]);

            } catch (\Exception $e) {
                $this->error("Failed to send reminder to {$student->email}: {$e->getMessage()}");
                Log::error("Payment reminder failed", [
                    'student_id' => $student->id,
                    'payment_id' => $payment->id,
                    'error' => $e->getMessage()
                ]);
                $skippedCount++;
            }
        }

        $this->info("Payment reminders completed!");
        $this->info("Sent: {$sentCount}");
        $this->info("Skipped: {$skippedCount}");
        $this->info("Total payments processed: " . ($sentCount + $skippedCount));

        return 0;
    }
}
