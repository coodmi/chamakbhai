<?php

use App\Http\Controllers\Backend\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\JobSeeker\RegisterController;
use App\Http\Controllers\JobSeeker\LoginController;
use App\Http\Controllers\JobSeeker\JobSeekerController;
use App\Http\Controllers\JobSeeker\ResumeController;
use Barryvdh\DomPDF\Facade;
use App\Models\Resume;

Route::get('/job-seeker-login', [FrontendController::class, 'jobSeekerLogin']);
Route::post('/job-seeker-login', [LoginController::class, 'login'])->name('jobSeekerLoginSubmit');
Route::post('/job-seeker-register', [RegisterController::class, 'register'])->name('jobSeekerRegister');
Route::get('/verify-email-job-seeker', [RegisterController::class, 'verifyEmail'])->name('verify.email.jobSeeker');

//forgot_password
Route::group(['prefix' => 'job-seeker'], function(){
    Route::get('/forgot-password', [RegisterController::class, 'forgotPassword'])->name('jobSeeker.forgot.password');
    Route::post('/forgot-password-otp', [RegisterController::class, 'otp'])->name('jobSeeker.send.otp');
    Route::get('/otp/{jobSeeker_slug}', [RegisterController::class, 'otpForm'])->name('jobSeeker.otp');
    Route::post('/check-otp', [RegisterController::class, 'checkOtp'])->name('jobSeeker.check.otp');
    Route::get('/reset-password/{jobSeeker_slug}', [RegisterController::class, 'resetPasswordForm'])->name('jobSeeker.reset.password.form');
    Route::post('/reset-password', [RegisterController::class, 'resetPassword'])->name('jobSeeker.reset.password');
});


Route::middleware(['auth:jobSeeker'])->group(function () {
    Route::get('/job-seeker-complete-profile', [FrontendController::class, 'jobSeekerCompleteProfile'])->name('jobSeeker.profile.complete');
    Route::post('/job-seeker-profile-submit', [RegisterController::class, 'jobSeekerProfileSubmit'])->name('jobSeekerProfile');
    Route::get('/job-seeker-edit-profile/{id}/{slug}', [ProfileController::class, 'jobSeekerProfileEdit'])->name('job.seeker.profile.edit');
    Route::post('/job-seeker-profile/update/{id}', [ProfileController::class, 'jobSeekerProfileUpdate'])->name('job.seeker.profile.update');
    Route::post('/job-seeker-profile/update/password/{id}', [ProfileController::class, 'jobSeekerPasswordUpdate'])->name('job.seeker.profile.update.password');

    //Must Complete Profile before going these routes
    Route::middleware(['complete.profile:jobSeeker'])->group(function () {
        Route::get('/job-seeker-dashboard', [FrontendController::class, 'jobSeekerDashboard'])->name('jobSeekerDashboard');
        Route::post('/job-seeker-logout', [LoginController::class, 'logout'])->name('jobSeeker.logout');
        Route::get('/job-seeker-find-jobs', [JobSeekerController::class, 'findJobs'])->name('jobSeeker.find.jobs');
        Route::get('/job-seeker-apply-job/{job}', [JobSeekerController::class, 'apply'])->name('jobSeeker.apply.job');
        Route::get('/job-seeker-apply-fail-job/{job}', [JobSeekerController::class, 'applyFail'])->name('jobSeeker.apply.job.fail');
        Route::get('/jobs/search', [JobSeekerController::class, 'search'])->name('jobs.search');
        Route::get('/job-seeker-applied-jobs', [JobSeekerController::class, 'appliedJobs'])->name('jobSeeker.applied.jobs');
        Route::get('/job-seeker-failed-jobs', [JobSeekerController::class, 'failedJobs'])->name('jobSeeker.failed.jobs');
        Route::get('/job-seeker-job-details/{job}', [JobSeekerController::class, 'jobDetails'])->name('jobSeeker.job.details');
        Route::get('/jobs/{job}/questions', [JobSeekerController::class, 'getQuestions']);
        Route::post('/job-seeker-submit-answers', [JobSeekerController::class, 'submitAnswers'])->name('jobSeeker.submit.answers');
        Route::get('/job-seeker-create-resume', [ResumeController::class, 'create'])->name('jobSeeker.create.resume');
        Route::get('/job-seeker-view-resume', [ResumeController::class, 'view'])->name('jobSeeker.view.resume');
        Route::post('/job-seeker-upload-resume', [ResumeController::class, 'upload'])->name('jobSeeker.upload.resume');
        Route::get('/resume/{id}/download-pdf', function ($id) {
            $resume = Resume::findOrFail($id);

            $pdf = PDF::loadView('frontend.userPanel.jobSeeker.resume.pdf', compact('resume'));


            return $pdf->stream('resume.pdf');  // Use stream instead of download to view in browser
        })->name('resume.download-pdf');
    });
});

