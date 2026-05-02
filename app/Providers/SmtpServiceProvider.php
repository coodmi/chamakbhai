<?php

namespace App\Providers;

use App\Services\SmtpConfigurationService;
use Illuminate\Support\ServiceProvider;

class SmtpServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Apply SMTP settings from database when the application boots
        try {
            SmtpConfigurationService::applySmtpSettings();
        } catch (\Exception $e) {
            // Silently fail if database is not available (e.g., during migrations)
            // This prevents errors during initial setup
        }
    }
}
