<?php

namespace App\Services;

use App\Models\Trainer;
use Illuminate\Support\Str;
use App\Notifications\TrainerRegistered;
use App\Notifications\TrainerOtp;
class TrainerRegisterService
{
    public function store($data)
    {
        $token = Str::random(64);
        $trainer = Trainer::create([
                'first_name' => $data->first_name,
                'last_name'=> $data->last_name,
                'slug' => Str::slug($data->first_name . ' ' . $data->last_name),
                'email' => $data->email,
                'phone' => $data->phone,
                'password'=> bcrypt($data->password),
                'remember_token' => $token,
            ]);

        $trainer->notify(new TrainerRegistered($token, $trainer));

        return $trainer;
    }

    public function verifyEmail($request)
    {
        $request->validate([
            'token' => 'required|string',
            'trainer_id' => 'required|exists:trainers,id',
        ]);

        $trainer = Trainer::findOrFail($request->trainer_id);

        if ($trainer->remember_token === $request->token) {
            $trainer->verified_at = now();
            $trainer->save();
            $token = Str::random(64);
            $trainer->remember_token = $token;

            return redirect('/trainer-login')->with('success', 'Your email has been verified successfully. You can now log in.');
        }

        return redirect('/trainer-login')->with('error', 'Invalid token or email verification failed.');
    }

    public function forgotPassword()
    {
        return view('frontend.auth.trainerForgotPassword');
    }

    public function otp($request)
    {
        $trainer = Trainer::where('email',$request->login_email)->first();
        if($trainer)
        {
            $otp = random_int(100000, 999999);
            $trainer->remember_token = $otp;
            $trainer->save();
            $trainer->notify(new TrainerOtp($otp, $trainer));
            return redirect()->route('trainer.otp', ['trainer_slug' => $trainer->slug])
                ->with('success', 'An OTP has been sent to your email. Please use it within the next 5 minutes to complete the verification.');
        }else{
            return redirect()->back()->with('error', 'Invalid email.');
        }

    }

    public function otpForm($trainer_slug)
    {
        $trainer = Trainer::where('slug',$trainer_slug)->first();
        return view('frontend.auth.trainerOtp', compact('trainer'));
    }

    public function checkOtp($request)
    {
        $request->validate([
            'otp' => 'required|integer|digits:6',
        ]);

        $trainer = Trainer::where('slug',$request->trainer_slug)->first();

        if($trainer){
            $otp = $trainer->remember_token;
            if($request->otp === $otp){
                return redirect()->route('trainer.reset.password.form', ['trainer_slug' => $trainer->slug]);
            }else{
                return redirect()->back()->with('error', 'The OTP you entered is invalid. Please try again.');
            }
        }else{
            return redirect()->back()->with('error', 'Invalid account.');
        }
    }

    public function resetPasswordForm($trainer_slug)
    {
        $trainer = Trainer::where('slug',$trainer_slug)->first();
        if($trainer){
            return view('frontend.auth.trainerResetPassword', compact('trainer'));
        }else{
            return redirect()->back()->with('error', 'Invalid account.');
        }
    }

    public function resetPassword($request)
    {
        $request->validate([
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[0-9]/', // Ensure at least one number is included
            ],
            'retype_password' => [
                'required',
                'string',
                'min:8',
                'regex:/[0-9]/', // Ensure at least one number is included
                'same:password', // Ensure the retype password matches the original password
            ],
        ], [
            'password.required' => 'The password is required.',
            'password.string' => 'The password must be a valid string.',
            'password.min' => 'The password must be at least 8 characters long.',
            'password.regex' => 'The password must include at least one number.',

            'retype_password.required' => 'Please confirm your password.',
            'retype_password.string' => 'The password confirmation must be a valid string.',
            'retype_password.min' => 'The password confirmation must be at least 8 characters long.',
            'retype_password.regex' => 'The password confirmation must include at least one number.',
            'retype_password.same' => 'The password confirmation does not match.',
        ]);

        $trainer = Trainer::where('slug',$request->trainer_slug)->first();
        if($trainer){
            $trainer->password = bcrypt($request->password);
            $trainer->remember_token = Str::random(64);
            $trainer->save();
            return redirect('/trainer-login')->with('success', 'Your password has been updated successfully. You can now log in.');
        }else{
            return redirect()->back()->with('error', 'Invalid account.');
        }
    }

    public function completeProfile($request)
    {
        $request->validate([
            'gender' => 'required|in:male,female',
            'address' => 'required|string|max:255',
            'qualification' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'avatar' => 'required|file|mimes:jpeg,png,jpg|max:2048',
        ], [
            'gender.required' => 'Please select your gender.',
            'gender.in' => 'The selected gender is invalid. Please choose either male or female.',
            'address.required' => 'Address is required. Please provide your address.',
            'address.string' => 'Address must be a valid string.',
            'address.max' => 'Address may not be greater than 255 characters.',
            'qualification.required' => 'Qualification is required. Please provide your last educational qualification.',
            'qualification.string' => 'Qualification must be a valid string.',
            'qualification.max' => 'Qualification may not be greater than 255 characters.',
            'country.required' => 'Country is required. Please provide your country.',
            'country.string' => 'Country must be a valid string.',
            'country.max' => 'Country may not be greater than 255 characters.',
            'avatar.required' => 'Avatar is required. Please upload your avatar.',
            'avatar.file' => 'Avatar must be a valid file.',
            'avatar.mimes' => 'Avatar must be a file of type: jpeg, png, jpg.',
            'avatar.max' => 'Avatar may not be greater than 2MB.',
        ]);
        if ($request->hasFile('avatar')) {
            $image = $request->file('avatar');
            $imageName = time().'.'.$image->extension();
            $image->move(public_path('images/profile/trainer'), $imageName);
            $imageUrl = url('images/profile/trainer/' . $imageName);
        }
        $trainer = Trainer::find($request->id);
        $trainer->gender = $request->gender;
        $trainer->address = $request->address;
        $trainer->qualification = $request->qualification;
        $trainer->country = $request->country;
        $trainer->avatar = $imageUrl;
        $trainer->save();
        return redirect()->route('trainerDashboard')->with('success','Profile completed successfully');
    }
}
