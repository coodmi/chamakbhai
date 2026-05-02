<?php

namespace App\Services;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;

class StudentLoginService
{
    protected $maxAttempts = 3; // Number of allowed attempts
    protected $decayMinutes = 1; // Block duration in minutes

    public function login($request)
    {
        $credentials = $request->only('email', 'password');
        
        $key = $this->throttleKey($request);

        if (RateLimiter::tooManyAttempts($key, $this->maxAttempts)) {
            throw ValidationException::withMessages([
                'email' => 'Too many login attempts. Please try again in ' . RateLimiter::availableIn($key) . ' seconds.',
            ]);
        }

        $student = Student::where('email', $credentials['email'])->first();
        
        if (!$student) {
            \Log::error('Validation failed: email does not exist.', ['email' => $credentials['email']]);
            throw ValidationException::withMessages([
                'email' => 'The provided email does not exist.',
            ]);
        }

        if (is_null($student->verified_at)) {
            throw ValidationException::withMessages([
                'email' => 'Your email is not verified. Please verify your email before logging in.',
            ]);
        }

        if (!Hash::check($credentials['password'], $student->password)) {
            RateLimiter::hit($key, $this->decayMinutes * 60);

            throw ValidationException::withMessages([
                'password' => 'The provided password is incorrect.',
            ]);
        }
        if (Auth::guard('student')->attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ])) {
            RateLimiter::clear($key);
            return true;
        }
        throw ValidationException::withMessages([
            'email' => 'Login failed. Please try again.',
        ]);
    }

    protected function throttleKey($request)
    {
        return Str::lower($request->input('email')) . '|' . $request->ip();
    }

    public function logout(){
        session()->flush();
    }
}
