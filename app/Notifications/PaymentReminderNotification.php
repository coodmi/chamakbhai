<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $payment;
    protected $daysUntilDue;

    /**
     * Create a new notification instance.
     */
    public function __construct($payment, $daysUntilDue)
    {
        $this->payment = $payment;
        $this->daysUntilDue = $daysUntilDue;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        // Check if student has payment reminders enabled
        $settings = $notifiable->notificationSettings;
        if (!$settings || !$settings->payment_reminders) {
            return [];
        }

        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $subject = $this->daysUntilDue <= 1 
            ? 'Payment Due Today - ৳' . number_format($this->payment->amount, 0)
            : 'Payment Reminder - Due in ' . $this->daysUntilDue . ' days';

        $urgencyMessage = $this->daysUntilDue <= 1
            ? 'Your payment is due today. Please make the payment to avoid any service interruption.'
            : "Your payment is due in {$this->daysUntilDue} days. Please ensure you make the payment on time.";

        return (new MailMessage)
                    ->subject($subject)
                    ->greeting('Hello ' . $notifiable->name . '!')
                    ->line('This is a reminder about your upcoming payment.')
                    ->line('**Course:** ' . $this->payment->installmentPlan->course->title)
                    ->line('**Amount:** ৳' . number_format($this->payment->amount, 0))
                    ->line('**Due Date:** ' . $this->payment->due_date->format('M d, Y'))
                    ->line($urgencyMessage)
                    ->action('Make Payment', route('student.installments'))
                    ->line('If you have already made this payment, please ignore this reminder.')
                    ->line('Thank you for your continued enrollment!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'payment_id' => $this->payment->id,
            'amount' => $this->payment->amount,
            'due_date' => $this->payment->due_date,
            'days_until_due' => $this->daysUntilDue,
            'course_title' => $this->payment->installmentPlan->course->title,
        ];
    }
}
