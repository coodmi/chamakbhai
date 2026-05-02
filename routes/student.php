<?php

use App\Http\Controllers\Backend\ProfileController;
use App\Http\Controllers\Student\CourseController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Student\AssignmentController;
use App\Http\Controllers\Student\RegisterController;
use App\Http\Controllers\Student\LoginController;
use App\Http\Controllers\Student\TutorsController;
use App\Http\Controllers\Student\StudentSettingsController;

// Student panel Route
Route::get('/student-login', [FrontendController::class, 'studentLogin'])->name('student.login');
Route::get('/student-signup', [FrontendController::class, 'studentSignup'])->name('student.signup.form');
Route::get('/student/forgot-password', [FrontendController::class, 'forgotPassword'])->name('student.forgot.password');
Route::get('/student/set-password-form', [FrontendController::class, 'setPasswordForm'])->name('student.set.password.form');
Route::post('/student/check', [FrontendController::class, 'studentCheck'])->name('student.check');
Route::post('/reset-password', [FrontendController::class, 'resetPassword'])->name('student.reset.password');

Route::post('/student-login', [LoginController::class, 'studentLogin'])->name('studentLogin');
Route::post('/student-register', [RegisterController::class, 'studentRegister'])->name('student.register');
Route::get('/verify-email', [RegisterController::class, 'verifyEmail'])->name('verify.email');
//forgot_password
Route::group(['prefix' => 'student'], function(){
    // Route::get('/forgot-password', [FrontendController::class, 'forgotPassword'])->name('student.forgot.password');
    Route::post('/forgot-password-otp', [RegisterController::class, 'otp'])->name('student.send.otp');
    Route::get('/otp/{student_slug}', [RegisterController::class, 'otpForm'])->name('student.otp');
    Route::post('/check-otp', [RegisterController::class, 'checkOtp'])->name('student.check.otp');
    Route::get('/reset-password/{student_slug}', [RegisterController::class, 'resetPasswordForm'])->name('student.reset.password.form');
    // Route::post('/reset-password', [RegisterController::class, 'resetPassword'])->name('student.reset.password');
});
Route::middleware(['auth:student'])->group(function () {
    Route::get('/student-complete-profile', [FrontendController::class, 'studentCompleteProfile'])->name('student.profile.complete');
    Route::post('/student-profile-submit', [RegisterController::class, 'studentProfileSubmit'])->name('studentProfile');
    Route::get('/student-edit-profile/{id}/{slug}', [ProfileController::class, 'studentProfileEdit'])->name('student.profile.edit');
    Route::post('/student-profile/update/password/{id}', [ProfileController::class, 'studentPasswordUpdate'])->name('student.profile.update.password');

    //Must Complete Profile before going these routes
    // Route::middleware(['complete.profile:student'])->group(function () {

    // });

    Route::get('/student-dashboard', [FrontendController::class, 'studentDashboard'])->name('studentDashboard');
    Route::post('/student-logout', [LoginController::class, 'studentLogout'])->name('student.logout');
    Route::get('/student-tutors', [TutorsController::class, 'index'])->name('student.tutor.index');
    Route::get('/student-tutors/show/{id}/{course}', [TutorsController::class, 'show'])->name('student.tutor.show');
    Route::get('/student-courses', [CourseController::class, 'index'])->name('courseEnroll.index');
    Route::get('/student-courses-enroll/{course_id}/{price}', [CourseController::class, 'store'])->name('courseEnroll.store');

    Route::post('/mark/complete/{id}', [CourseController::class, 'topicComplete'])
        ->name('mark.complete')
        ->middleware('lesson.access');
    Route::get('/student/lesson/{id}/{course_id}/videos', [CourseController::class, 'lessonVideos'])->name('student.lesson.videos');

    // Enhanced course viewer routes with access control
    Route::get('/course/{courseId}/view', [CourseController::class, 'viewCourse'])
        ->name('student.course.view')
        ->middleware('course.access');
    Route::get('/course/{courseId}/view/{lessonId}', [CourseController::class, 'viewCourse'])
        ->name('student.course.view.lesson')
        ->middleware(['course.access', 'quiz.access:lesson']);

    // API routes for access checking
    Route::get('/api/lesson/{lessonId}/access', [CourseController::class, 'checkLessonAccess'])
        ->name('api.lesson.access');
    Route::get('/api/course/{courseId}/access', [CourseController::class, 'checkCourseAccess'])
        ->name('api.course.access');
    Route::get('/student-courses-assignments', [AssignmentController::class, 'index'])->name('student.assignment');
    Route::get('/student-assignments-show/{id}', [AssignmentController::class, 'show'])->name('assignment.show');
    Route::post('/student-assignments-feedback/{id}', [AssignmentController::class, 'feedbackStore'])->name('assignment.feedback.store');
    Route::post('/student-assignments-submit/{id}', [AssignmentController::class, 'submit'])->name('assignment.submit');

    // AJAX endpoints for real-time discussion
    Route::post('/student-assignments-send-message/{id}', [AssignmentController::class, 'sendMessage'])->name('assignment.send.message');
    Route::get('/student-assignments-get-messages/{id}', [AssignmentController::class, 'getMessages'])->name('assignment.get.messages');




    Route::get('/student-assignments-download/{assignmentId}/{fileType?}', [AssignmentController::class, 'downloadFile'])->name('assignment.download');




    // Student Installment Routes
    Route::group(['prefix' => 'installments', 'as' => 'installments.'], function () {
        Route::get('/', [\App\Http\Controllers\Frontend\StudentInstallmentController::class, 'index'])->name('index');
        Route::get('/dashboard', [\App\Http\Controllers\Frontend\StudentInstallmentController::class, 'dashboardIndex'])->name('dashboard');
        Route::get('/payments', [\App\Http\Controllers\Frontend\StudentInstallmentController::class, 'payments'])->name('payments');
        Route::get('/history', [\App\Http\Controllers\Frontend\StudentInstallmentController::class, 'paymentHistory'])->name('history');
        Route::get('/upcoming', [\App\Http\Controllers\Frontend\StudentInstallmentController::class, 'upcoming'])->name('upcoming');
        Route::get('/overdue', [\App\Http\Controllers\Frontend\StudentInstallmentController::class, 'overdue'])->name('overdue');
        Route::get('/{id}', [\App\Http\Controllers\Frontend\StudentInstallmentController::class, 'show'])->name('show');
        Route::get('/payment/{paymentId}', [\App\Http\Controllers\Frontend\StudentInstallmentController::class, 'makePayment'])->name('payment');
    });

    // Legacy route for backward compatibility
    Route::get('/student-installments', [\App\Http\Controllers\Frontend\StudentInstallmentController::class, 'dashboardIndex'])->name('student.installments');
    Route::post('/student-assignments-unsubmit/{id}', [AssignmentController::class, 'unsubmit'])->name('assignment.unsubmit');

    // Student Subscription Management Routes
    Route::group(['prefix' => 'subscription', 'as' => 'student.subscription.'], function () {
        Route::get('/', [\App\Http\Controllers\Student\SubscriptionController::class, 'index'])->name('index');
        Route::get('/history', [\App\Http\Controllers\Student\SubscriptionController::class, 'history'])->name('history');
        Route::get('/upgrade', [\App\Http\Controllers\Student\SubscriptionController::class, 'upgrade'])->name('upgrade');
        Route::post('/cancel', [\App\Http\Controllers\Student\SubscriptionController::class, 'cancel'])->name('cancel');
    });

    Route::get('/student-certificate', [CourseController::class, 'courseCertificate'])->name('student.course.certificate');
    Route::get('/student-profile', [CourseController::class, 'studentProfile'])->name('student.profile');
    Route::post('/student-profile/update/{id}', [ProfileController::class, 'studentProfileUpdate'])->name('student.profile.update');

    // Student Settings Routes
    Route::get('/student-settings', [StudentSettingsController::class, 'index'])->name('student.settings.index');
    Route::post('/student-settings/notifications', [StudentSettingsController::class, 'updateNotificationSettings'])->name('student.settings.notifications.update');
    Route::post('/student-settings/billing', [StudentSettingsController::class, 'updateBillingInformation'])->name('student.settings.billing.update');
    Route::post('/student-settings/password', [StudentSettingsController::class, 'updatePassword'])->name('student.settings.password.update');

    // Student Certificate Routes
    Route::group(['prefix' => 'student-certificates', 'as' => 'student.certificates.'], function () {
        Route::get('/', [\App\Http\Controllers\Student\CertificateController::class, 'index'])->name('index');
        Route::get('/{id}', [\App\Http\Controllers\Student\CertificateController::class, 'show'])->name('show');
        Route::get('/{id}/download', [\App\Http\Controllers\Student\CertificateController::class, 'download'])->name('download');
        Route::post('/request', [\App\Http\Controllers\Student\CertificateController::class, 'requestCertificate'])->name('request');
        Route::post('/progress', [\App\Http\Controllers\Student\CertificateController::class, 'getProgress'])->name('progress');
        Route::get('/verify/{certificateId}', [\App\Http\Controllers\Student\CertificateController::class, 'verify'])->name('verify');
    });
});
