<?php

use App\Http\Controllers\Recruiter\JobController;
use App\Http\Controllers\Backend\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Recruiter\RegisterController;
use App\Http\Controllers\Recruiter\LoginController;

Route::get('/recruiter-login', [FrontendController::class, 'recruiterLogin']);
Route::post('/recruiter-login', [LoginController::class, 'login'])->name('recruiterLoginSubmit');
Route::post('/recruiter-register', [RegisterController::class, 'register'])->name('recruiterRegister');
Route::get('/verify-email-recruiter', [RegisterController::class, 'verifyEmail'])->name('verify.email.recruiter');

//forgot_password
Route::group(['prefix' => 'recruiter'], function(){
    Route::get('/forgot-password', [RegisterController::class, 'forgotPassword'])->name('recruiter.forgot.password');
    Route::post('/forgot-password-otp', [RegisterController::class, 'otp'])->name('recruiter.send.otp');
    Route::get('/otp/{recruiter_slug}', [RegisterController::class, 'otpForm'])->name('recruiter.otp');
    Route::post('/check-otp', [RegisterController::class, 'checkOtp'])->name('recruiter.check.otp');
    Route::get('/reset-password/{recruiter_slug}', [RegisterController::class, 'resetPasswordForm'])->name('recruiter.reset.password.form');
    Route::post('/reset-password', [RegisterController::class, 'resetPassword'])->name('recruiter.reset.password');
});


Route::middleware(['auth:recruiter'])->group(function () {
    Route::get('/recruiter-complete-profile', [FrontendController::class, 'recruiterCompleteProfile'])->name('recruiter.profile.complete');
    Route::post('/recruiter-profile-submit', [RegisterController::class, 'recruiterProfileSubmit'])->name('recruiterProfile');
    Route::get('/recruiter-edit-profile/{id}/{slug}', [ProfileController::class, 'recruiterProfileEdit'])->name('recruiter.profile.edit');
    Route::post('/recruiter-profile/update/{id}', [ProfileController::class, 'recruiterProfileUpdate'])->name('recruiter.profile.update');
    Route::post('/recruiter-profile/update/password/{id}', [ProfileController::class, 'recruiterPasswordUpdate'])->name('recruiter.profile.update.password');

    //Must Complete Profile before going these routes
    Route::middleware(['complete.profile:recruiter'])->group(function () {
        Route::get('/recruiter-dashboard', [FrontendController::class, 'recruiterDashboard'])->name('recruiterDashboard');
        Route::post('/recruiter-logout', [LoginController::class, 'logout'])->name('recruiter.logout');
        
        Route::get('/recruiter-jobs', [JobController::class, 'index'])->name('recruiter.job.index');
        Route::get('/recruiter-jobs/create', [JobController::class, 'create'])->name('recruiter.job.create');
        Route::post('/recruiter-jobs/store', [JobController::class, 'store'])->name('recruiter.job.store');
        Route::get('/recruiter-jobs/show/{id}/{job}', [JobController::class, 'show'])->name('recruiter.job.show');
        Route::get('/recruiter-jobs/edit/{id}/{job}', [JobController::class, 'edit'])->name('recruiter.job.edit');
        Route::post('/recruiter-jobs/update/{id}/{job}', [JobController::class, 'update'])->name('recruiter.job.update');
        Route::delete('/recruiter-jobs/destroy/{id}/{job}', [JobController::class, 'destroy'])->name('recruiter.job.destroy');

        Route::get('/recruiter-jobs/assesment/edit/{id}/{question}', [JobController::class, 'assesmentEdit'])->name('recruiter.job.assesment.edit');
        Route::post('/recruiter-jobs/assesment/update/{id}/{question}', [JobController::class, 'assesmentUpdate'])->name('recruiter.job.assesment.update');
        Route::delete('/recruiter-jobs/assesment/destroy/{id}/{question}', [JobController::class, 'assesmentDestroy'])->name('recruiter.job.assesment.destroy');

        Route::get('/recruiter-jobs/candidates', [JobController::class, 'candidateIndex'])->name('recruiter.job.candidate.index');
        Route::get('/recruiter-jobs/candidates/short-listed', [JobController::class, 'candidateShortlisted'])->name('recruiter.job.candidate.shortlisted');
    });
});


