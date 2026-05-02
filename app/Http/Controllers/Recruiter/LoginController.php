<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Http\Requests\RecruiterLoginRequest;
use App\Services\RecruiterLoginService;
use Exception;

class LoginController extends Controller
{
    public function login(RecruiterLoginRequest $request, RecruiterLoginService $recruiterLoginService)
    {
        try {
            $recruiterLoginService->login($request);
            $this->setSuccessMessage('Login successful!');
            return redirect()->route('recruiterDashboard');
        } catch (Exception $exception) {
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back()->withErrors($exception->validator)->withInput();
        }
    }

    public function logout(RecruiterLoginService $recruiterLoginService){
        $recruiterLoginService->logout('recruiter');
        return redirect('/recruiter-login')->with('success', 'You have been logged out successfully.');
    }
}

