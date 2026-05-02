<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\UserSubscription;
use App\Notifications\SubscriptionExpiringNotification;
use App\Notifications\SubscriptionExpiredNotification;
use Carbon\Carbon;

class SendSubscriptionReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscriptions:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send expiration reminder emails to students with expiring subscriptions';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting subscription reminder process...');

        // Send reminders for subscriptions expiring in 7 days
        $expiringSoon = UserSubscription::with(['student', 'subscriptionPlan'])
            ->where('status', 'active')
            ->where('is_lifetime', false)
            ->whereBetween('expires_at', [now()->addDays(6), now()->addDays(8)])
            ->get();

        $reminderCount = 0;
        foreach ($expiringSoon as $subscription) {
            if ($subscription->student && $subscription->student->email) {
                $subscription->student->notify(new SubscriptionExpiringNotification($subscription));
                $reminderCount++;
            }
        }

        if ($reminderCount > 0) {
            $this->info("Sent {$reminderCount} expiration reminder(s) for subscriptions expiring in 7 days.");
        }

        // Send reminders for subscriptions expiring in 3 days
        $expiringVerySoon = UserSubscription::with(['student', 'subscriptionPlan'])
            ->where('status', 'active')
            ->where('is_lifetime', false)
            ->whereBetween('expires_at', [now()->addDays(2), now()->addDays(4)])
            ->get();

        $urgentReminderCount = 0;
        foreach ($expiringVerySoon as $subscription) {
            if ($subscription->student && $subscription->student->email) {
                $subscription->student->notify(new SubscriptionExpiringNotification($subscription));
                $urgentReminderCount++;
            }
        }

        if ($urgentReminderCount > 0) {
            $this->info("Sent {$urgentReminderCount} urgent expiration reminder(s) for subscriptions expiring in 3 days.");
        }

        // Send notifications for recently expired subscriptions (within last 24 hours)
        $recentlyExpired = UserSubscription::with(['student', 'subscriptionPlan'])
            ->where('status', 'active')
            ->where('is_lifetime', false)
            ->whereBetween('expires_at', [now()->subDay(), now()])
            ->get();

        $expiredNotificationCount = 0;
        foreach ($recentlyExpired as $subscription) {
            if ($subscription->student && $subscription->student->email) {
                // Mark as expired first
                $subscription->expire();
                
                // Send expired notification
                $subscription->student->notify(new SubscriptionExpiredNotification($subscription));
                $expiredNotificationCount++;
            }
        }

        if ($expiredNotificationCount > 0) {
            $this->info("Sent {$expiredNotificationCount} expiration notification(s) for recently expired subscriptions.");
        }

        if ($reminderCount === 0 && $urgentReminderCount === 0 && $expiredNotificationCount === 0) {
            $this->info('No subscription reminders to send at this time.');
        }

        $this->info('Subscription reminder process completed.');
    }
}
