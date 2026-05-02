<?php

namespace App\Services;

use App\Models\JobSeeker;
use Illuminate\Support\Str;
use App\Notifications\JobSeekerRegistered;
use App\Notifications\JobSeekerOtp;
use App\Models\JobSeekerSkill;
use Auth;

class JobSeekerRegisterService
{
    public function store($data)
    {
        $token = Str::random(64);
        $jobSeeker = JobSeeker::create([
                'first_name' => $data->first_name,
                'last_name'=> $data->last_name,
                'slug' => Str::slug($data->first_name . ' ' . $data->last_name),
                'email' => $data->email,
                'phone' => $data->phone,
                'password'=> bcrypt($data->password),
                'remember_token' => $token,
            ]);

        $jobSeeker->notify(new JobSeekerRegistered($token, $jobSeeker));

        return $jobSeeker;
    }

    public function verifyEmail($request)
    {
        $request->validate([
            'token' => 'required|string',
            'job_seeker_id' => 'required|exists:job_seekers,id',
        ]);

        $jobSeeker = JobSeeker::findOrFail($request->job_seeker_id);

        if ($jobSeeker->remember_token === $request->token) {
            $jobSeeker->verified_at = now();
            $jobSeeker->save();
            $token = Str::random(64);
            $jobSeeker->remember_token = $token;

            return redirect('/job-seeker-login')->with('success', 'Your email has been verified successfully. You can now log in.');
        }

        return redirect('/job-seeker-login')->with('error', 'Invalid token or email verification failed.');
    }
    public function forgotPassword()
    {
        return view('frontend.auth.job-seekerForgotPassword');
    }

    public function otp($request)
    {
        $jobSeeker = JobSeeker::where('email',$request->login_email)->first();
        if($jobSeeker)
        {
            $otp = random_int(100000, 999999);
            $jobSeeker->remember_token = $otp;
            $jobSeeker->save();
            $jobSeeker->notify(new JobSeekerOtp($otp, $jobSeeker));
            return redirect()->route('jobSeeker.otp', ['jobSeeker_slug' => $jobSeeker->slug])
                ->with('success', 'An OTP has been sent to your email. Please use it within the next 5 minutes to complete the verification.');
        }else{
            return redirect()->back()->with('error', 'Invalid email.');
        }

    }

    public function otpForm($jobSeeker_slug)
    {
        $jobSeeker = JobSeeker::where('slug',$jobSeeker_slug)->first();
        return view('frontend.auth.job-seekerOtp', compact('jobSeeker'));
    }

    public function checkOtp($request)
    {
        $request->validate([
            'otp' => 'required|integer|digits:6',
        ]);

        $jobSeeker = JobSeeker::where('slug',$request->jobSeeker_slug)->first();

        if($jobSeeker){
            $otp = $jobSeeker->remember_token;
            if($request->otp === $otp){
                return redirect()->route('jobSeeker.reset.password.form', ['jobSeeker_slug' => $jobSeeker->slug]);
            }else{
                return redirect()->back()->with('error', 'The OTP you entered is invalid. Please try again.');
            }
        }else{
            return redirect()->back()->with('error', 'Invalid account.');
        }
    }

    public function resetPasswordForm($jobSeeker_slug)
    {
        $jobSeeker = JobSeeker::where('slug',$jobSeeker_slug)->first();
        if($jobSeeker){
            return view('frontend.auth.job-seekerResetPassword', compact('jobSeeker'));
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

        $jobSeeker = JobSeeker::where('slug',$request->jobSeeker_slug)->first();
        if($jobSeeker){
            $jobSeeker->password = bcrypt($request->password);
            $jobSeeker->remember_token = Str::random(64);
            $jobSeeker->save();
            return redirect('/job-seeker-login')->with('success', 'Your password has been updated successfully. You can now log in.');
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
            'skills' => 'required|array|min:1',
            'skills.*' => 'exists:skills,id',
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
            'skills.required' => 'Please select at least one skill.',
            'skills.array' => 'Skills must be an array of IDs.',
            'skills.*.exists' => 'The selected skill ID is invalid.',
        ]);
        if ($request->hasFile('avatar')) {
            $image = $request->file('avatar');
            $imageName = time().'.'.$image->extension();
            $image->move(public_path('images/profile/jobSeeker'), $imageName);
            $imageUrl = url('images/profile/jobSeeker/' . $imageName);
        }
        $jobSeeker = JobSeeker::find($request->id);
        $jobSeeker->gender = $request->gender;
        $jobSeeker->address = $request->address;
        $jobSeeker->qualification = $request->qualification;
        $jobSeeker->country = $request->country;
        $jobSeeker->avatar = $imageUrl;
        $jobSeeker->save();
        foreach ($request->skills as $skillId) {
            JobSeekerSkill::create([
                'job_seeker_id' => Auth::id(),
                'skill_id' => $skillId,
            ]);
        }
        return redirect()->route('jobSeekerDashboard')->with('success','Profile completed successfully');
    }
}
