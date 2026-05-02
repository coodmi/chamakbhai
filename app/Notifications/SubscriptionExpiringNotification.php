<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\UserSubscription;

class SubscriptionExpiringNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $subscription;

    /**
     * Create a new notification instance.
     */
    public function __construct(UserSubscription $subscription)
    {
        $this->subscription = $subscription;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $daysRemaining = $this->subscription->days_remaining;
        $planName = $this->subscription->subscriptionPlan->name;
        $expiryDate = $this->subscription->expires_at->format('M d, Y');

        return (new MailMessage)
                    ->subject('Your Subscription is Expiring Soon')
                    ->greeting('Hello ' . $notifiable->name . '!')
                    ->line("Your {$planName} subscription is expiring in {$daysRemaining} day(s).")
                    ->line("Expiry Date: {$expiryDate}")
                    ->line('To continue enjoying unlimited access to all courses, please renew your subscription.')
                    ->action('Renew Subscription', url('/subscriptions'))
                    ->line('If you have any questions, please contact our support team.')
                    ->line('Thank you for being a valued member!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'subscription_id' => $this->subscription->id,
            'plan_name' => $this->subscription->subscriptionPlan->name,
            'expires_at' => $this->subscription->expires_at,
            'days_remaining' => $this->subscription->days_remaining,
        ];
    }
}
