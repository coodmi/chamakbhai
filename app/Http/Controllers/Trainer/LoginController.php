<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Http\Requests\TrainerLoginRequest;
use App\Services\TrainerLoginService;
use Exception;

class LoginController extends Controller
{
    public function login(TrainerLoginRequest $request, TrainerLoginService $trainerLoginService)
    {
        try {
            $trainerLoginService->login($request);
            $this->setSuccessMessage('Login successful!');
            return redirect()->route('trainerDashboard');
        } catch (Exception $exception) {
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back()->withErrors($exception->validator)->withInput();
        }
    }

    public function logout(TrainerLoginService $trainerLoginService){
        $trainerLoginService->logout('trainer');
        return redirect('/trainer-login')->with('success', 'You have been logged out successfully.');
    }
}
