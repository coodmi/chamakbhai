<?php

namespace App\Services;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\Trainer;
use Illuminate\Support\Facades\Auth;

class TrainerLoginService
{
    protected $maxAttempts = 3; // Number of allowed attempts
    protected $decayMinutes = 10; // Block duration in minutes

    public function login($request)
    {
        $credentials = $request->only('login_email', 'login_password');
        $key = $this->throttleKey($request);

        if (RateLimiter::tooManyAttempts($key, $this->maxAttempts)) {
            throw ValidationException::withMessages([
                'login_email' => [__('Too many login attempts. Please try again in ' . RateLimiter::availableIn($key) . ' seconds.')],
            ]);
        }

        $trainer = Trainer::where('email', $credentials['login_email'])->first();

        if (!$trainer) {
            throw ValidationException::withMessages([
                'login_email' => __('The provided email does not exist.'),
            ]);
        }

        if (is_null($trainer->verified_at)) {
            throw ValidationException::withMessages([
                'login_email' => __('Your email is not verified. Please verify your email before logging in.'),
            ]);
        }

        if (!Hash::check($credentials['login_password'], $trainer->password)) {
            RateLimiter::hit($key, $this->decayMinutes * 60);

            throw ValidationException::withMessages([
                'login_password' => __('The provided password is incorrect.'),
            ]);
        }
        if (Auth::guard('trainer')->attempt([
            'email' => $credentials['login_email'],
            'password' => $credentials['login_password'],
        ])) {
            RateLimiter::clear($key);
            return true;
        }
        throw ValidationException::withMessages([
            'login_email' => __('Login failed. Please try again.'),
        ]);
    }


    protected function throttleKey($request)
    {
        return Str::lower($request->input('login_email')) . '|' . $request->ip();
    }

    public function logout($guard){
        Auth::guard($guard)->logout();
    }
}
