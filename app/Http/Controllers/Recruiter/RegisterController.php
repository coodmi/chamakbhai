<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\RecruiterRegisterRequest;
use App\Services\RecruiterRegisterService;
use Exception;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{
    public function register(RecruiterRegisterRequest $request, RecruiterRegisterService $recruiterRegisterService){
        try{
            $recruiterRegisterService->store($request);
            return redirect()->back()->with('success', 'A verification link has been sent to your email');
        }catch (Exception $exception) {
            Log::error('Recruiter registration failed: ' . $exception->getMessage());

            return redirect()->back()->with('error', 'An error occurred with mail sending while registering the recruiter contact with support.');
        }
    }

    public function verifyEmail(Request $request, RecruiterRegisterService $recruiterRegisterService)
    {
        return $recruiterRegisterService->verifyEmail($request);
    }

    public function forgotPassword(RecruiterRegisterService $recruiterRegisterService)
    {
        return $recruiterRegisterService->forgotPassword();
    }

    public function otp(Request $request, RecruiterRegisterService $recruiterRegisterService)
    {
        return $recruiterRegisterService->otp($request);
    }

    public function otpForm($recruiter_slug, RecruiterRegisterService $recruiterRegisterService)
    {
        return $recruiterRegisterService->otpForm($recruiter_slug);
    }

    public function checkOtp(Request $request, RecruiterRegisterService $recruiterRegisterService)
    {
        return $recruiterRegisterService->checkOtp($request);
    }

    public function resetPasswordForm($recruiter_slug, RecruiterRegisterService $recruiterRegisterService)
    {
        return $recruiterRegisterService->resetPasswordForm($recruiter_slug);
    }

    public function resetPassword(Request $request, RecruiterRegisterService $recruiterRegisterService)
    {
        return $recruiterRegisterService->resetPassword($request);
    }

    public function recruiterProfileSubmit(Request $request, RecruiterRegisterService $recruiterRegisterService){
        return $recruiterRegisterService->completeProfile($request);
    }


}
