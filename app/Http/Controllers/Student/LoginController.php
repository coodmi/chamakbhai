<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentLoginRequest;
use App\Services\StudentLoginService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function studentLogin(Request $request, StudentLoginService $studentLoginService)
    {
        try {
            $studentLoginService->login($request);
            $this->setSuccessMessage('Login successful!');

            // Check if there's a redirect URL from the payment page
            $redirectTo = $request->input('redirect_to');
            if ($redirectTo && filter_var($redirectTo, FILTER_VALIDATE_URL)) {
                return redirect($redirectTo);
            }

            return redirect()->route('studentDashboard');
        } catch (ValidationException $exception) {
            // Add validation errors to the session manually
            return redirect()->back()
                ->withInput() // Preserve the input data
                ->withErrors($exception->errors()); // Pass the validation errors
        }
    }

    public function studentLogout(StudentLoginService $studentLoginService){
        $studentLoginService->logout('student');
        $this->setSuccessMessage('You have been logged out successfully.');
        return redirect()->route('student.login');
    }
}
