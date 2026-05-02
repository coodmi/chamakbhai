<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\JobSeekerPasswordUpdateRequest;
use App\Http\Requests\JobSeekerProfileUpdateRequest;
use App\Http\Requests\RecruiterPasswordUpdateRequest;
use App\Http\Requests\RecruiterProfileUpdateRequest;
use App\Http\Requests\StudentPasswordUpdateRequest;
use App\Http\Requests\StudentProfileUpdateRequest;
use App\Http\Requests\TrainerPasswordUpdateRequest;
use App\Http\Requests\TrainerProfileUpdateRequest;
use App\Models\JobSeeker;
use App\Models\Recruiter;
use App\Models\Student;
use App\Models\Trainer;
use App\Services\JobSeekerProfileService;
use App\Services\RecruiterProfileService;
use App\Services\StudentProfileService;
use App\Services\TrainerProfileService;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    public function studentProfileEdit($id){
        $student = Student::findOrFail($id);
        return view('frontend.auth.studentProfileEdit', compact('student'));
    }

    public function studentProfileUpdate($id, StudentProfileUpdateRequest $request, StudentProfileService $studentProfileService)
    {
        $student = Student::findOrFail($id);
        $studentProfileService->updateProfile($student, $request);

        return redirect()->route('studentDashboard')->with('success', 'Profile updated successfully.');
    }

    public function studentPasswordUpdate($id, StudentPasswordUpdateRequest $request, StudentProfileService $studentProfileService)
    {
        try {
            $student = Student::findOrFail($id);
            $studentProfileService->updatePassword($student, $request->validated());
            return redirect()->route('studentDashboard')->with('success', 'Password updated successfully.');
        } catch (ValidationException $exception) {
            return redirect()->back()->withErrors($exception->validator)->withInput();
        }

    }

    // trainer profile

    public function trainerProfileEdit($id){
        $trainer = Trainer::findOrFail($id);
        return view('frontend.auth.trainerProfileEdit', compact('trainer'));
    }

    public function trainerProfileUpdate($id, TrainerProfileUpdateRequest $request, TrainerProfileService $trainerProfileService)
    {
        $trainer = Trainer::findOrFail($id);
        $trainerProfileService->updateProfile($trainer, $request->validated());

        return redirect()->route('trainerDashboard')->with('success', 'Profile updated successfully.');
    }

    public function trainerPasswordUpdate($id, TrainerPasswordUpdateRequest $request, TrainerProfileService $trainerProfileService)
    {
        try {
            $trainer = Trainer::findOrFail($id);
            $trainerProfileService->updatePassword($trainer, $request->validated());
            return redirect()->route('trainerDashboard')->with('success', 'Password updated successfully.');
        } catch (ValidationException $exception) {
            return redirect()->back()->withErrors($exception->validator)->withInput();
        }

    }

    // recruiter profile
    
    public function recruiterProfileEdit($id){
        $recruiter = Recruiter::findOrFail($id);
        return view('frontend.auth.recruiterProfileEdit', compact('recruiter'));
    }

    public function recruiterProfileUpdate($id, RecruiterProfileUpdateRequest $request, RecruiterProfileService $recruiterProfileService)
    {
        $recruiter = Recruiter::findOrFail($id);
        $recruiterProfileService->updateProfile($recruiter, $request->validated());

        return redirect()->route('recruiterDashboard')->with('success', 'Profile updated successfully.');
    }

    public function recruiterPasswordUpdate($id, RecruiterPasswordUpdateRequest $request, RecruiterProfileService $recruiterProfileService)
    {
        try {
            $recruiter = Recruiter::findOrFail($id);
            $recruiterProfileService->updatePassword($recruiter, $request->validated());
            return redirect()->route('recruiterDashboard')->with('success', 'Password updated successfully.');
        } catch (ValidationException $exception) {
            return redirect()->back()->withErrors($exception->validator)->withInput();
        }

    }

    // job-seeker profile
    
    public function jobseekerProfileEdit($id){
        $jobseeker = JobSeeker::findOrFail($id);
        return view('frontend.auth.jobseekerProfileEdit', compact('jobseeker'));
    }

    public function jobseekerProfileUpdate($id, JobSeekerProfileUpdateRequest $request, JobSeekerProfileService $jobseekerProfileService)
    {
        $jobseeker = JobSeeker::findOrFail($id);
        $jobseekerProfileService->updateProfile($jobseeker, $request->validated());

        return redirect()->route('jobSeekerDashboard')->with('success', 'Profile updated successfully.');
    }

    public function jobseekerPasswordUpdate($id, JobSeekerPasswordUpdateRequest $request, JobSeekerProfileService $jobseekerProfileService)
    {
        try {
            $jobseeker = JobSeeker::findOrFail($id);
            $jobseekerProfileService->updatePassword($jobseeker, $request->validated());
            return redirect()->route('jobSeekerDashboard')->with('success', 'Password updated successfully.');
        } catch (ValidationException $exception) {
            return redirect()->back()->withErrors($exception->validator)->withInput();
        }

    }
}
