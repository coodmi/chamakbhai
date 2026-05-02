<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\TrainerRegisterRequest;
use App\Services\TrainerRegisterService;
use Exception;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{
    public function register(TrainerRegisterRequest $request, TrainerRegisterService $trainerRegisterService){
        try {
            $trainerRegisterService->store($request);

            return response()->json([
                'success' => true,
                'message' => 'A verification link has been sent to your email'
            ]);
        } catch (Exception $exception) {
            Log::error('Trainer registration failed: ' . $exception->getMessage());

            return response()->json([
                'success' => false,
                'error' => 'An error occurred with mail sending while registering the trainer, please contact support.'
            ]);
        }
    }

    public function verifyEmail(Request $request, TrainerRegisterService $trainerRegisterService)
    {
        return $trainerRegisterService->verifyEmail($request);
    }

    public function forgotPassword(TrainerRegisterService $trainerRegisterService)
    {
        return $trainerRegisterService->forgotPassword();
    }

    public function otp(Request $request, TrainerRegisterService $trainerRegisterService)
    {
        return $trainerRegisterService->otp($request);
    }

    public function otpForm($trainer_slug, TrainerRegisterService $trainerRegisterService)
    {
        return $trainerRegisterService->otpForm($trainer_slug);
    }

    public function checkOtp(Request $request, TrainerRegisterService $trainerRegisterService)
    {
        return $trainerRegisterService->checkOtp($request);
    }

    public function resetPasswordForm($trainer_slug, TrainerRegisterService $trainerRegisterService)
    {
        return $trainerRegisterService->resetPasswordForm($trainer_slug);
    }

    public function resetPassword(Request $request, TrainerRegisterService $trainerRegisterService)
    {
        return $trainerRegisterService->resetPassword($request);
    }

    public function trainerProfileSubmit(Request $request, TrainerRegisterService $trainerRegisterService){
        return $trainerRegisterService->completeProfile($request);
    }


}
