<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\UserSubscription;
use App\Services\SubscriptionService;
use Carbon\Carbon;

class ExpireSubscriptions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'subscriptions:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Expire subscriptions that have passed their expiration date';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting subscription expiration process...');

        $subscriptionService = new SubscriptionService();
        $expiredCount = $subscriptionService->expireSubscriptions();

        if ($expiredCount > 0) {
            $this->info("Expired {$expiredCount} subscription(s).");
        } else {
            $this->info('No subscriptions to expire.');
        }

        // Also check for subscriptions expiring soon and log them
        $expiringSoon = UserSubscription::expiringSoon(7)->count();
        if ($expiringSoon > 0) {
            $this->warn("{$expiringSoon} subscription(s) are expiring within the next 7 days.");
        }

        $this->info('Subscription expiration process completed.');
    }
}
