<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StudentRegisterRequest;
use App\Services\StudentRegisterService;
use Exception;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{
    public function studentRegister(StudentRegisterRequest $request, StudentRegisterService $studentRegisterService)
    {
        try{
            $studentRegisterService->store($request);

            // Check if there's a redirect URL from the payment page
            $redirectTo = $request->input('redirect_to');
            if ($redirectTo && filter_var($redirectTo, FILTER_VALIDATE_URL)) {
                return redirect($redirectTo)->with('success', 'Registration successful! Please complete your payment.');
            }

            $getPreviousUrl = session()->pull('previous');
            return redirect($getPreviousUrl)->with('success', 'Registration successful');
        }catch (Exception $exception) {
            Log::error('Student registration failed: ' . $exception->getMessage());

            return redirect()->back()->with('error', 'An error occurred with mail sending while registering the student contact with support.');
        }
    }

    public function verifyEmail(Request $request, StudentRegisterService $studentRegisterService)
    {
        return $studentRegisterService->verifyEmail($request);
    }

    public function forgotPassword(StudentRegisterService $studentRegisterService)
    {
        return $studentRegisterService->forgotPassword();
    }

    public function otp(Request $request, StudentRegisterService $studentRegisterService)
    {
        return $studentRegisterService->otp($request);
    }

    public function otpForm($student_slug, StudentRegisterService $studentRegisterService)
    {
        return $studentRegisterService->otpForm($student_slug);
    }

    public function checkOtp(Request $request, StudentRegisterService $studentRegisterService)
    {
        return $studentRegisterService->checkOtp($request);
    }

    

    // public function resetPassword(Request $request, StudentRegisterService $studentRegisterService)
    // {
    //     return $studentRegisterService->resetPassword($request);
    // }

    public function studentProfileSubmit(Request $request, StudentRegisterService $studentRegisterService){
        return $studentRegisterService->completeProfile($request);
    }

}
