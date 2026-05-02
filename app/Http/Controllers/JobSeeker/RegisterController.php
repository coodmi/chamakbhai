<?php

namespace App\Http\Controllers\JobSeeker;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\JobSeekerRegisterRequest;
use App\Services\JobSeekerRegisterService;
use Exception;

class RegisterController extends Controller
{
    public function register(JobSeekerRegisterRequest $request, JobSeekerRegisterService $jobSeekerRegisterService){
        try{
            $jobSeekerRegisterService->store($request);
            $this->setSuccessMessage('A verification link has been sent to your email');
            return redirect()->back();
        }catch(Exception $exception){
            Log::error('Job Seeker registration failed: ' . $exception->getMessage());

            return redirect()->back()->with('error', 'An error occurred with mail sending while registering the job seeker contact with support.');
        }
    }

    public function verifyEmail(Request $request, JobSeekerRegisterService $jobSeekerRegisterService)
    {
        return $jobSeekerRegisterService->verifyEmail($request);
    }

    public function forgotPassword(JobSeekerRegisterService $jobSeekerRegisterService)
    {
        return $jobSeekerRegisterService->forgotPassword();
    }

    public function otp(Request $request, JobSeekerRegisterService $jobSeekerRegisterService)
    {
        return $jobSeekerRegisterService->otp($request);
    }

    public function otpForm($jobSeeker_slug, JobSeekerRegisterService $jobSeekerRegisterService)
    {
        return $jobSeekerRegisterService->otpForm($jobSeeker_slug);
    }

    public function checkOtp(Request $request, JobSeekerRegisterService $jobSeekerRegisterService)
    {
        return $jobSeekerRegisterService->checkOtp($request);
    }

    public function resetPasswordForm($jobSeeker_slug, JobSeekerRegisterService $jobSeekerRegisterService)
    {
        return $jobSeekerRegisterService->resetPasswordForm($jobSeeker_slug);
    }

    public function resetPassword(Request $request, JobSeekerRegisterService $jobSeekerRegisterService)
    {
        return $jobSeekerRegisterService->resetPassword($request);
    }

    public function jobSeekerProfileSubmit(Request $request, JobSeekerRegisterService $jobSeekerRegisterService){
        return $jobSeekerRegisterService->completeProfile($request);
    }


}
