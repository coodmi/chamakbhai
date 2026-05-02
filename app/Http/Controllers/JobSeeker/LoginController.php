<?php

namespace App\Http\Controllers\JobSeeker;

use App\Http\Controllers\Controller;
use App\Http\Requests\JobSeekerLoginRequest;
use App\Services\JobSeekerLoginService;
use Exception;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function login(JobSeekerLoginRequest $request, JobSeekerLoginService $jobSeekerLoginService)
    {
        try {
            $jobSeekerLoginService->login($request);
            $this->setSuccessMessage('Login successful!');
            return redirect()->route('jobSeekerDashboard');
        } catch (Exception $exception) {
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back()->withErrors($exception->validator)->withInput();
        }
    }

    public function logout(JobSeekerLoginService $jobSeekerLoginService){
        $jobSeekerLoginService->logout('jobSeeker');
        return redirect('/job-seeker-login')->with('success', 'You have been logged out successfully.');
    }
}
