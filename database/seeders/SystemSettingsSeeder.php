<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class SystemSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'key' => 'ssl_commission_percentage',
                'value' => '2.5',
                'type' => 'number',
                'group' => 'payment',
                'title' => 'SSL Commerce Commission Percentage',
                'description' => 'Percentage of commission deducted by SSL Commerce from total earnings',
                'is_active' => true,
            ],
            [
                'key' => 'site_currency',
                'value' => 'BDT',
                'type' => 'string', 
                'group' => 'general',
                'title' => 'Site Currency',
                'description' => 'Default currency for the platform',
                'is_active' => true,
            ],
            [
                'key' => 'currency_symbol',
                'value' => '৳',
                'type' => 'string',
                'group' => 'general', 
                'title' => 'Currency Symbol',
                'description' => 'Currency symbol to display',
                'is_active' => true,
            ],
            [
                'key' => 'admin_dashboard_theme',
                'value' => 'modern',
                'type' => 'string',
                'group' => 'dashboard',
                'title' => 'Dashboard Theme',
                'description' => 'Admin dashboard visual theme',
                'is_active' => true,
            ],
            [
                'key' => 'show_commission_in_stats',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'dashboard',
                'title' => 'Show Commission in Stats',
                'description' => 'Whether to show commission deduction in dashboard statistics',
                'is_active' => true,
            ],
        ];

        foreach ($settings as $setting) {
            SystemSetting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}