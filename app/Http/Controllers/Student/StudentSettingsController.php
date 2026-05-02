<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\StudentNotificationSettings;
use App\Models\StudentBillingInformation;
use App\Http\Requests\StudentPasswordUpdateRequest;
use App\Services\StudentProfileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class StudentSettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:student');
    }

    /**
     * Display the student settings page.
     */
    public function index()
    {
        $student = Auth::guard('student')->user();
        
        // Get or create notification settings
        $notificationSettings = $student->getOrCreateNotificationSettings();
        
        // Get billing information if exists
        $billingInformation = $student->billingInformation;
        
        return view('frontend.userPanel.student.settings', compact(
            'student',
            'notificationSettings', 
            'billingInformation'
        ));
    }

    /**
     * Update notification settings.
     */
    public function updateNotificationSettings(Request $request)
    {
        try {
            $student = Auth::guard('student')->user();

            if (!$student) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated.'
                ], 401);
            }

            // Convert string values to boolean
            $courseAnnouncements = in_array($request->get('course_announcements'), ['1', 'true', true, 1]);
            $assignmentDeadlines = in_array($request->get('assignment_deadlines'), ['1', 'true', true, 1]);
            $paymentReminders = in_array($request->get('payment_reminders'), ['1', 'true', true, 1]);

            $notificationSettings = $student->getOrCreateNotificationSettings();

            $notificationSettings->update([
                'course_announcements' => $courseAnnouncements,
                'assignment_deadlines' => $assignmentDeadlines,
                'payment_reminders' => $paymentReminders,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Notification settings updated successfully.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update billing information.
     */
    public function updateBillingInformation(Request $request)
    {
        $student = Auth::guard('student')->user();
        
        $validator = Validator::make($request->all(), [
            'billing_name' => 'required|string|max:255',
            'billing_address' => 'required|string|max:500',
            'billing_city' => 'required|string|max:100',
            'billing_state' => 'required|string|max:100',
            'billing_postal_code' => 'required|string|max:20',
            'billing_country' => 'required|string|max:100',
            'auto_populate_checkout' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please check your input and try again.',
                'errors' => $validator->errors()
            ], 422);
        }

        $billingInformation = $student->billingInformation()->updateOrCreate(
            ['student_id' => $student->id],
            [
                'billing_name' => $request->billing_name,
                'billing_address' => $request->billing_address,
                'billing_city' => $request->billing_city,
                'billing_state' => $request->billing_state,
                'billing_postal_code' => $request->billing_postal_code,
                'billing_country' => $request->billing_country,
                'auto_populate_checkout' => $request->boolean('auto_populate_checkout'),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Billing information updated successfully.',
            'data' => $billingInformation
        ]);
    }

    /**
     * Update password.
     */
    public function updatePassword(StudentPasswordUpdateRequest $request, StudentProfileService $studentProfileService)
    {
        try {
            $student = Auth::guard('student')->user();
            
            if (!$student) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated.'
                ], 401);
            }

            $studentProfileService->updatePassword($student, $request->validated());
            
            return response()->json([
                'success' => true,
                'message' => 'Password updated successfully.'
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Password update failed.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }
}
