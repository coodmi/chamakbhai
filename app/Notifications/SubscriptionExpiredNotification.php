<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\UserSubscription;

class SubscriptionExpiredNotification extends Notification implements ShouldQueue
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
        $planName = $this->subscription->subscriptionPlan->name;
        $expiryDate = $this->subscription->expires_at->format('M d, Y');

        return (new MailMessage)
                    ->subject('Your Subscription Has Expired')
                    ->greeting('Hello ' . $notifiable->name . '!')
                    ->line("Your {$planName} subscription expired on {$expiryDate}.")
                    ->line('You no longer have access to premium courses and features.')
                    ->line('To regain unlimited access to all courses, please renew your subscription.')
                    ->action('Renew Now', url('/subscriptions'))
                    ->line('We miss you! Come back and continue your learning journey with us.')
                    ->line('If you have any questions, please contact our support team.');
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
            'expired_at' => $this->subscription->expires_at,
        ];
    }
}
