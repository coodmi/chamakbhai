<?php

use App\Http\Controllers\Backend\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Trainer\RegisterController;
use App\Http\Controllers\Trainer\LoginController;
use App\Http\Controllers\Trainer\CourseController;
use App\Http\Controllers\Trainer\AssignmentController;
use App\Http\Controllers\Trainer\LessonController;
use App\Http\Controllers\Trainer\WhatYouGetController;
use App\Http\Controllers\Trainer\QuizController as TrainerQuizController;

Route::get('/trainer-login', [FrontendController::class, 'trainerLogin'])->name('trainer.login');
Route::post('/trainer-login', [LoginController::class, 'login'])->name('trainerLoginSubmit');
Route::post('/trainer-register', [RegisterController::class, 'register'])->name('trainerRegister');
Route::get('/verify-email-trainer', [RegisterController::class, 'verifyEmail'])->name('verify.email.trainer');
//forgot_password
Route::group(['prefix' => 'trainer'], function(){
    Route::get('/forgot-password', [RegisterController::class, 'forgotPassword'])->name('trainer.forgot.password');
    Route::post('/forgot-password-otp', [RegisterController::class, 'otp'])->name('trainer.send.otp');
    Route::get('/otp/{trainer_slug}', [RegisterController::class, 'otpForm'])->name('trainer.otp');
    Route::post('/check-otp', [RegisterController::class, 'checkOtp'])->name('trainer.check.otp');
    Route::get('/reset-password/{trainer_slug}', [RegisterController::class, 'resetPasswordForm'])->name('trainer.reset.password.form');
    Route::post('/reset-password', [RegisterController::class, 'resetPassword'])->name('trainer.reset.password');
});


Route::middleware(['auth:trainer'])->group(function () {
    // Dashboard
    Route::get('/trainer-dashboard', [FrontendController::class, 'trainerDashboard'])->name('trainerDashboard');
    Route::post('/trainer-logout', [LoginController::class, 'logout'])->name('trainer.logout');

    // Courses Management
    Route::get('/trainer-courses', [CourseController::class, 'index'])->name('trainer.courses.index');
    Route::get('/trainer-courses/create', [CourseController::class, 'create'])->name('trainer.courses.create');
    Route::post('/trainer-courses', [CourseController::class, 'store'])->name('trainer.courses.store');
    Route::get('/trainer-courses/{course}/edit', [CourseController::class, 'edit'])->name('trainer.courses.edit');
    Route::put('/trainer-courses/{course}', [CourseController::class, 'update'])->name('trainer.courses.update');
    Route::delete('/trainer-courses/{course}', [CourseController::class, 'destroy'])->name('trainer.courses.destroy');
    Route::patch('/trainer-courses/{course}/toggle-status', [CourseController::class, 'toggleStatus'])->name('trainer.courses.toggle-status');

    // Course Modules Management
    Route::get('/trainer-modules', [\App\Http\Controllers\Trainer\ModuleController::class, 'index'])->name('trainer.modules.index');
    Route::get('/trainer-modules/create', [\App\Http\Controllers\Trainer\ModuleController::class, 'create'])->name('trainer.modules.create');
    Route::post('/trainer-modules', [\App\Http\Controllers\Trainer\ModuleController::class, 'store'])->name('trainer.modules.store');
    Route::get('/trainer-modules/{module}/edit', [\App\Http\Controllers\Trainer\ModuleController::class, 'edit'])->name('trainer.modules.edit');
    Route::put('/trainer-modules/{module}', [\App\Http\Controllers\Trainer\ModuleController::class, 'update'])->name('trainer.modules.update');
    Route::delete('/trainer-modules/{module}', [\App\Http\Controllers\Trainer\ModuleController::class, 'destroy'])->name('trainer.modules.destroy');

    // Lessons Management
    Route::get('/trainer-lessons', [LessonController::class, 'index'])->name('trainer.lessons.index');
    Route::get('/trainer-lessons/create', [LessonController::class, 'create'])->name('trainer.lessons.create');
    Route::get('/trainer-lessons/get-modules', [LessonController::class, 'getModules'])->name('trainer.lessons.get-modules');
    Route::post('/trainer-lessons', [LessonController::class, 'store'])->name('trainer.lessons.store');
    Route::get('/trainer-lessons/{lesson}', [LessonController::class, 'show'])->name('trainer.lessons.show');
    Route::get('/trainer-lessons/{lesson}/edit', [LessonController::class, 'edit'])->name('trainer.lessons.edit');
    Route::put('/trainer-lessons/{lesson}', [LessonController::class, 'update'])->name('trainer.lessons.update');
    Route::delete('/trainer-lessons/{lesson}', [LessonController::class, 'destroy'])->name('trainer.lessons.destroy');

    // Assignments Management
    Route::get('/trainer-assignments', [AssignmentController::class, 'index'])->name('trainer.assignments.index');
    Route::get('/trainer-assignments/create', [AssignmentController::class, 'create'])->name('trainer.assignments.create');
    Route::post('/trainer-assignments', [AssignmentController::class, 'store'])->name('trainer.assignments.store');
    Route::get('/trainer-assignments/{assignment}/edit', [AssignmentController::class, 'edit'])->name('trainer.assignments.edit');
    Route::put('/trainer-assignments/{assignment}', [AssignmentController::class, 'update'])->name('trainer.assignments.update');
    Route::delete('/trainer-assignments/{assignment}', [AssignmentController::class, 'destroy'])->name('trainer.assignments.destroy');
    Route::get('/trainer-assignments/{assignment}/submissions', [AssignmentController::class, 'submissions'])->name('trainer.assignments.submissions');
    Route::get('/trainer-assignments/submissions/{submission}', [AssignmentController::class, 'viewSubmission'])->name('trainer.assignments.view-submission');
    Route::post('/trainer-assignments/submissions/{submission}/grade', [AssignmentController::class, 'gradeSubmission'])->name('trainer.assignments.grade-submission');

    // Assignment Discussions Management
    Route::get('/trainer-assignment-discussions', [AssignmentController::class, 'discussions'])->name('trainer.assignment.discussions');
    Route::get('/trainer-assignment-discussions/{assignment}', [AssignmentController::class, 'discussionDetail'])->name('trainer.assignment.discussion.detail');
    Route::post('/trainer-assignment-discussions/{assignment}/send-message', [AssignmentController::class, 'sendDiscussionMessage'])->name('trainer.assignment.discussion.send');
    Route::get('/trainer-assignment-discussions/{assignment}/get-messages', [AssignmentController::class, 'getDiscussionMessages'])->name('trainer.assignment.discussion.messages');
    Route::get('/trainer-assignment-discussions/{assignment}/unread-counts', [AssignmentController::class, 'getUnreadCounts'])->name('trainer.assignment.discussion.unread-counts');

    // Quiz Management
    Route::get('/trainer-quiz-management', [TrainerQuizController::class, 'index'])->name('trainer.quiz.index');
    Route::get('/trainer-quiz-management/create', [TrainerQuizController::class, 'create'])->name('trainer.quiz.create');
    Route::post('/trainer-quiz-management', [TrainerQuizController::class, 'store'])->name('trainer.quiz.store');
    Route::get('/trainer-quiz-management/{quiz}', [TrainerQuizController::class, 'show'])->name('trainer.quiz.show');
    Route::get('/trainer-quiz-management/{quiz}/edit', [TrainerQuizController::class, 'edit'])->name('trainer.quiz.edit');
    Route::put('/trainer-quiz-management/{quiz}', [TrainerQuizController::class, 'update'])->name('trainer.quiz.update');
    Route::delete('/trainer-quiz-management/{quiz}', [TrainerQuizController::class, 'destroy'])->name('trainer.quiz.destroy');
    Route::patch('/trainer-quiz-management/{quiz}/toggle-status', [TrainerQuizController::class, 'toggleStatus'])->name('trainer.quiz.toggle-status');

    // Quiz Questions Management
    Route::get('/trainer-quiz-management/{quiz}/questions', [TrainerQuizController::class, 'questions'])->name('trainer.quiz.questions');
    Route::post('/trainer-quiz-management/{quiz}/questions', [TrainerQuizController::class, 'storeQuestion'])->name('trainer.quiz.questions.store');
    Route::get('/trainer-quiz-management/{quiz}/questions/{question}/edit', [TrainerQuizController::class, 'editQuestion'])->name('trainer.quiz.questions.edit');
    Route::put('/trainer-quiz-management/{quiz}/questions/{question}', [TrainerQuizController::class, 'updateQuestion'])->name('trainer.quiz.questions.update');
    Route::delete('/trainer-quiz-management/{quiz}/questions/{question}', [TrainerQuizController::class, 'destroyQuestion'])->name('trainer.quiz.questions.destroy');

    // Quiz Results and Analytics
    Route::get('/trainer-quiz-management/{quiz}/results', [TrainerQuizController::class, 'results'])->name('trainer.quiz.results');
    Route::get('/trainer-quiz-management/{quiz}/export', [TrainerQuizController::class, 'exportResults'])->name('trainer.quiz.export');

    // AJAX endpoints
    Route::get('/trainer-quiz-management/get-lessons', [TrainerQuizController::class, 'getLessons'])->name('trainer.quiz.get-lessons');

    // Students Management
    Route::get('/trainer-students', [\App\Http\Controllers\Trainer\StudentController::class, 'index'])->name('trainer.students.index');

    // Analytics
    Route::get('/trainer-analytics', [\App\Http\Controllers\Trainer\AnalyticsController::class, 'index'])->name('trainer.analytics.index');

    // Profile Management
    Route::get('/trainer-profile', [\App\Http\Controllers\Trainer\ProfileController::class, 'index'])->name('trainer.profile.index');
    Route::get('/trainer-profile/edit', [\App\Http\Controllers\Trainer\ProfileController::class, 'edit'])->name('trainer.profile.edit');
    Route::put('/trainer-profile', [\App\Http\Controllers\Trainer\ProfileController::class, 'update'])->name('trainer.profile.update');

    // Settings
    Route::get('/trainer-settings', [\App\Http\Controllers\Trainer\SettingsController::class, 'index'])->name('trainer.settings.index');
    Route::put('/trainer-settings', [\App\Http\Controllers\Trainer\SettingsController::class, 'update'])->name('trainer.settings.update');
    Route::put('/trainer-settings/password', [\App\Http\Controllers\Trainer\SettingsController::class, 'updatePassword'])->name('trainer.settings.password');

    // Legacy routes for backward compatibility (will be deprecated)
    Route::get('/trainer-course-index', [CourseController::class, 'index'])->name('trainer.course.index');
    Route::get('/trainer-course-create', [CourseController::class, 'create'])->name('trainer.course.create');
    Route::post('/trainer-course-store', [CourseController::class, 'store'])->name('trainer.course.store');
    Route::get('/trainer-course/{course}/edit', [CourseController::class, 'edit'])->name('trainer.course.edit');
    Route::put('/trainer-course/{course}/update', [CourseController::class, 'update'])->name('trainer.course.update');
    Route::get('/trainer-course/{course}/active', [CourseController::class, 'active'])->name('trainer.course.active');
    Route::get('/trainer-course/{course}/inactive', [CourseController::class, 'inactive'])->name('trainer.course.inactive');
    Route::delete('/trainer-course/{course}/destroy', [CourseController::class, 'destroy'])->name('trainer.course.destroy');
    Route::get('/trainer-assignment-index', [AssignmentController::class, 'index'])->name('trainer.assignment.index');
    Route::get('/trainer-assignment-create', [AssignmentController::class, 'create'])->name('trainer.assignment.create');
    Route::post('/trainer-assignment-store', [AssignmentController::class, 'store'])->name('trainer.assignment.store');
    Route::get('/trainer-assignment/{assignment}/edit', [AssignmentController::class, 'edit'])->name('trainer.assignment.edit');
    Route::put('/trainer-assignment/{assignment}', [AssignmentController::class, 'update'])->name('trainer.assignment.update');
    Route::delete('/trainer-assignment/{assignment}', [AssignmentController::class, 'destroy'])->name('trainer.assignment.destroy');
    Route::get('/trainer-assignment-answers', [AssignmentController::class, 'answerIndex'])->name('trainer.assignment.answer.index');
    Route::get('/trainer-assignment-answer/{answer}/view', [AssignmentController::class, 'answerView'])->name('trainer.assignment.answer.view');
    Route::get('/trainer-assignment/{assignment}/submissions', [AssignmentController::class, 'submissions'])->name('trainer.assignment.submissions');
    Route::get('/trainer-assignment/{assignment}/submissions/{student}/grade', [AssignmentController::class, 'gradeSubmission'])->name('trainer.assignment.grade');
    Route::post('/trainer-assignment/{assignment}/submissions/{student}/grade', [AssignmentController::class, 'storeGrade'])->name('trainer.assignment.store-grade');
    Route::post('/trainer-assignment-answer-feedback', [AssignmentController::class, 'answerFeedback'])->name('trainer.assignment.answer.feedback');
    Route::get('/trainer-assignment-marks', [AssignmentController::class, 'marks'])->name('trainer.assignment.marks');
    Route::get('/trainer-lesson-index', [LessonController::class, 'index'])->name('trainer.lesson.index');
    Route::get('/trainer-lesson-create', [LessonController::class, 'create'])->name('trainer.lesson.create');
    Route::post('trainer-lesson-store', [LessonController::class, 'store'])->name('trainer.lesson.store');
});

