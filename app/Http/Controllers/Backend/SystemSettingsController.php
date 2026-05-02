<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class SystemSettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display system settings
     */
    public function index()
    {
        $paymentSettings = SystemSetting::where('group', 'payment')
            ->where('is_active', true)
            ->get()
            ->keyBy('key');
            
        $generalSettings = SystemSetting::where('group', 'general')
            ->where('is_active', true)
            ->get()
            ->keyBy('key');
            
        $dashboardSettings = SystemSetting::where('group', 'dashboard')
            ->where('is_active', true)
            ->get()
            ->keyBy('key');

        return view('backend.pages.settings.index', compact(
            'paymentSettings',
            'generalSettings', 
            'dashboardSettings'
        ));
    }

    /**
     * Update system settings
     */
    public function update(Request $request)
    {
        // Validation removed - accept all input

        try {
            // Update payment settings
            SystemSetting::set(
                'ssl_commission_percentage',
                $request->ssl_commission_percentage ?? '2.5',
                'number',
                'payment',
                'SSL Commerce Commission Percentage',
                'Percentage of commission deducted by SSL Commerce from total earnings'
            );

            SystemSetting::set(
                'trainer_commission_percentage',
                $request->trainer_commission_percentage ?? '30',
                'number',
                'payment',
                'Trainer Commission Percentage',
                'Percentage of student payments that trainers receive as commission'
            );

            // Update general settings  
            SystemSetting::set(
                'site_currency',
                $request->site_currency ?? 'BDT',
                'string',
                'general',
                'Site Currency',
                'Default currency for the platform'
            );

            SystemSetting::set(
                'currency_symbol',
                $request->currency_symbol ?? '৳',
                'string',
                'general',
                'Currency Symbol',
                'Currency symbol to display'
            );

            // Update dashboard settings
            SystemSetting::set(
                'admin_dashboard_theme',
                $request->admin_dashboard_theme ?? 'modern',
                'string',
                'dashboard',
                'Dashboard Theme',
                'Admin dashboard visual theme'
            );

            SystemSetting::set(
                'show_commission_in_stats',
                $request->has('show_commission_in_stats') ? 1 : 0,
                'boolean',
                'dashboard',
                'Show Commission in Stats',
                'Whether to show commission deduction in dashboard statistics'
            );

            // Clear all settings cache
            SystemSetting::clearCache();

            return redirect()->back()->with('success', 'Settings updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update settings: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Reset settings to default
     */
    public function resetToDefault()
    {
        try {
            // Reset to default values
            SystemSetting::set('ssl_commission_percentage', '2.5', 'number', 'payment');
            SystemSetting::set('trainer_commission_percentage', '30', 'number', 'payment');
            SystemSetting::set('site_currency', 'BDT', 'string', 'general');
            SystemSetting::set('currency_symbol', '৳', 'string', 'general');
            SystemSetting::set('admin_dashboard_theme', 'modern', 'string', 'dashboard');
            SystemSetting::set('show_commission_in_stats', '1', 'boolean', 'dashboard');
            
            SystemSetting::clearCache();

            return redirect()->back()->with('success', 'Settings reset to default values successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to reset settings: ' . $e->getMessage());
        }
    }

    /**
     * Get setting value via AJAX
     */
    public function getValue(Request $request)
    {
        $key = $request->input('key');
        
        if (!$key) {
            return response()->json(['error' => 'Key is required'], 400);
        }

        $value = SystemSetting::get($key);
        
        return response()->json(['value' => $value]);
    }
}