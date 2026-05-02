<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\SmtpSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Validator;

class SmtpSettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display the SMTP settings page.
     */
    public function index()
    {
        $smtpSettings = SmtpSettings::getActive();
        return view('backend.pages.smtp-settings.index', compact('smtpSettings'));
    }

    /**
     * Store or update SMTP settings.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'smtp_host' => 'required|string|max:255',
            'smtp_port' => 'required|integer|min:1|max:65535',
            'smtp_username' => 'required|string|max:255',
            'smtp_password' => 'required|string|max:255',
            'smtp_encryption' => 'required|in:tls,ssl,none',
            'from_email' => 'required|email|max:255',
            'from_name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Create or update SMTP settings
        $smtpSettings = SmtpSettings::updateOrCreate(
            ['is_active' => true],
            [
                'smtp_host' => $request->smtp_host,
                'smtp_port' => $request->smtp_port,
                'smtp_username' => $request->smtp_username,
                'smtp_password' => $request->smtp_password,
                'smtp_encryption' => $request->smtp_encryption,
                'from_email' => $request->from_email,
                'from_name' => $request->from_name,
                'is_active' => true,
            ]
        );

        // Update Laravel mail configuration
        $this->updateMailConfig($smtpSettings);

        return redirect()->back()->with('success', 'SMTP settings saved successfully.');
    }

    /**
     * Test SMTP configuration by sending a test email.
     */
    public function testEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'test_email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide a valid email address.'
            ], 422);
        }

        // Check if we're testing current form data or saved settings
        $isTestingFormData = $request->has(['smtp_host', 'smtp_port', 'smtp_username', 'smtp_password']);
        
        if ($isTestingFormData) {
            // Validate form data for testing
            $formValidator = Validator::make($request->all(), [
                'smtp_host' => 'required|string|max:255',
                'smtp_port' => 'required|integer|min:1|max:65535',
                'smtp_username' => 'required|string|max:255',
                'smtp_password' => 'required|string|max:255',
                'smtp_encryption' => 'required|in:tls,ssl,none',
                'from_email' => 'required|email|max:255',
                'from_name' => 'required|string|max:255',
            ]);

            if ($formValidator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please fill in all required SMTP fields correctly: ' . $formValidator->errors()->first()
                ], 422);
            }

            // Create temporary settings object from form data
            $smtpSettings = (object) [
                'smtp_host' => $request->smtp_host,
                'smtp_port' => (int) $request->smtp_port,
                'smtp_username' => $request->smtp_username,
                'smtp_password' => $request->smtp_password,
                'smtp_encryption' => $request->smtp_encryption,
                'from_email' => $request->from_email,
                'from_name' => $request->from_name,
            ];

            $testSource = 'current form data';
        } else {
            // Use saved settings
            $smtpSettings = SmtpSettings::getActive();
            
            if (!$smtpSettings) {
                return response()->json([
                    'success' => false,
                    'message' => 'No SMTP settings configured. Please save settings first or test with current form data.'
                ], 400);
            }

            $testSource = 'saved settings';
        }

        try {
            // Temporarily update mail configuration
            $this->updateMailConfig($smtpSettings);

            // Send test email
            Mail::raw('This is a test email from your SMTP configuration.\n\nTest performed using: ' . $testSource, function ($message) use ($request, $smtpSettings) {
                $message->to($request->test_email)
                        ->subject('SMTP Test Email - Configuration Verification')
                        ->from($smtpSettings->from_email, $smtpSettings->from_name);
            });

            return response()->json([
                'success' => true,
                'message' => 'Test email sent successfully to ' . $request->test_email . ' using ' . $testSource . '.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send test email using ' . $testSource . ': ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update Laravel mail configuration with SMTP settings.
     */
    private function updateMailConfig($smtpSettings)
    {
        // Handle both SmtpSettings model and plain object
        $host = is_object($smtpSettings) ? $smtpSettings->smtp_host : $smtpSettings['smtp_host'];
        $port = is_object($smtpSettings) ? $smtpSettings->smtp_port : $smtpSettings['smtp_port'];
        $username = is_object($smtpSettings) ? $smtpSettings->smtp_username : $smtpSettings['smtp_username'];
        $password = is_object($smtpSettings) ? $smtpSettings->smtp_password : $smtpSettings['smtp_password'];
        $encryption = is_object($smtpSettings) ? $smtpSettings->smtp_encryption : $smtpSettings['smtp_encryption'];
        $fromEmail = is_object($smtpSettings) ? $smtpSettings->from_email : $smtpSettings['from_email'];
        $fromName = is_object($smtpSettings) ? $smtpSettings->from_name : $smtpSettings['from_name'];

        Config::set('mail.mailers.smtp.host', $host);
        Config::set('mail.mailers.smtp.port', $port);
        Config::set('mail.mailers.smtp.username', $username);
        Config::set('mail.mailers.smtp.password', $password);
        Config::set('mail.mailers.smtp.encryption', $encryption === 'none' ? null : $encryption);
        Config::set('mail.from.address', $fromEmail);
        Config::set('mail.from.name', $fromName);
    }
}
