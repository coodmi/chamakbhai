<?php

namespace App\Services;

use App\Models\Student;
use App\Notifications\StudentOtp;
use App\Notifications\StudentRegistered;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StudentRegisterService
{
    public function store($data)
    {
        
        $token = Str::random(64);
        $student = Student::create([
            'name' => $data->name,
            'slug' => Str::slug($data->name),
            'email' => $data->email,
            'phone' => $data->phone,
            'password'=> bcrypt($data->password),
            'remember_token' => $token,
            'verified_at' => Carbon::now(),
        ]);

        // Automatically log in the user after registration
        Auth::guard('student')->login($student);

        return $student;
    }

    public function verifyEmail($request)
    {
        $request->validate([
            'token' => 'required|string',
            'student_id' => 'required|exists:students,id',
        ]);

        $student = Student::findOrFail($request->student_id);

        if ($student->remember_token === $request->token) {
            $student->verified_at = now();
            $student->save();
            $token = Str::random(64);
            $student->remember_token = $token;

            return redirect('/student-login')->with('success', 'Your email has been verified successfully. You can now log in.');
        }

        return redirect('/student-login')->with('error', 'Invalid token or email verification failed.');
    }

    

    public function otp($request)
    {
        $student = Student::where('email',$request->login_email)->first();
        if($student)
        {
            $otp = random_int(100000, 999999);
            $student->remember_token = $otp;
            $student->save();
            $student->notify(new StudentOtp($otp, $student));
            return redirect()->route('student.otp', ['student_slug' => $student->slug])
                ->with('success', 'An OTP has been sent to your email. Please use it within the next 5 minutes to complete the verification.');
        }else{
            return redirect()->back()->with('error', 'Invalid email.');
        }

    }

    public function otpForm($student_slug)
    {
        $student = Student::where('slug',$student_slug)->first();
        return view('frontend.auth.studentOtp', compact('student'));
    }

    public function checkOtp($request)
    {
        $request->validate([
            'otp' => 'required|integer|digits:6',
        ]);

        $student = Student::where('slug',$request->student_slug)->first();

        if($student){
            $otp = $student->remember_token;
            if($request->otp === $otp){
                return redirect()->route('student.reset.password.form', ['student_slug' => $student->slug]);
            }else{
                return redirect()->back()->with('error', 'The OTP you entered is invalid. Please try again.');
            }
        }else{
            return redirect()->back()->with('error', 'Invalid account.');
        }
    }

    public function resetPasswordForm($student_slug)
    {
        $student = Student::where('slug',$student_slug)->first();
        if($student){
            return view('frontend.auth.studentResetPassword', compact('student'));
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
                'confirmed', // Ensure the retype password matches the original password
            ],
            'password_confirmation' => [
                'required',
                'string',
                'min:8',
                'regex:/[0-9]/', // Ensure at least one number is included
            ],
        ], [
            'password.required' => 'The password is required.',
            'password.string' => 'The password must be a valid string.',
            'password.min' => 'The password must be at least 8 characters long.',
            'password.regex' => 'The password must include at least one number.',
            'password.confirmed' => 'The password confirmation does not match.',
        
            'password_confirmation.required' => 'Please confirm your password.',
            'password_confirmation.string' => 'The password confirmation must be a valid string.',
            'password_confirmation.min' => 'The password confirmation must be at least 8 characters long.',
            'password_confirmation.regex' => 'The password confirmation must include at least one number.',
        ]);


        $student = Student::where('id',session()->get('studentId'))->first();
        dd($student);
        if($student){
            $student->password = bcrypt($request->password);
            $student->remember_token = Str::random(64);
            $student->save();
            return redirect('/student-login')->with('success', 'Your password has been updated successfully. You can now log in.');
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
            $image->move(public_path('images/profile/student'), $imageName);
            $imageUrl = url('images/profile/student/' . $imageName);
        }
        $student = Student::find($request->id);
        $student->gender = $request->gender;
        $student->address = $request->address;
        $student->qualification = $request->qualification;
        $student->country = $request->country;
        $student->avatar = $imageUrl;
        $student->save();
        return redirect()->route('studentDashboard')->with('success','Profile completed successfully');
    }
}
