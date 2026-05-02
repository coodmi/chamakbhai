<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\BatchController;
use App\Http\Controllers\Backend\BatchTemplateController;
use App\Http\Controllers\Student\BatchAwareCourseController;

/*
|--------------------------------------------------------------------------
| Batch Management Routes
|--------------------------------------------------------------------------
|
| These routes handle the new batch system functionality including
| batch creation, content management, templates, and student access.
|
*/

// Admin Batch Management Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    
    // Enhanced Batch Routes
    Route::prefix('course/{course}/batch')->name('course.batch.')->group(function () {
        Route::get('/', [BatchController::class, 'index'])->name('index');
        Route::get('/create', [BatchController::class, 'create'])->name('create');
        Route::post('/', [BatchController::class, 'store'])->name('store');
        Route::get('/{batch}', [BatchController::class, 'show'])->name('show');
        Route::get('/{batch}/edit', [BatchController::class, 'edit'])->name('edit');
        Route::put('/{batch}', [BatchController::class, 'update'])->name('update');
        Route::delete('/{batch}', [BatchController::class, 'destroy'])->name('destroy');
        Route::post('/{batch}/activate', [BatchController::class, 'activate'])->name('activate');
        
        // Batch Content Management Routes
        Route::prefix('{batch}/content')->name('content.')->group(function () {
            Route::get('/edit', [BatchController::class, 'editContent'])->name('edit');
            Route::post('/add', [BatchController::class, 'addContent'])->name('add');
            Route::delete('/remove', [BatchController::class, 'removeContent'])->name('remove');
            Route::put('/update', [BatchController::class, 'updateContent'])->name('update');
            Route::put('/order', [BatchController::class, 'updateContentOrder'])->name('order');
            Route::put('/toggle-status', [BatchController::class, 'toggleContentStatus'])->name('toggle-status');
        });
        
        // Batch Comparison
        Route::get('/{batch1}/compare/{batch2}', [BatchController::class, 'compare'])->name('compare');
        
        // Template Creation from Batch
        Route::post('/{batch}/create-template', [BatchController::class, 'createTemplate'])->name('create-template');
    });
    
    // Batch Template Management Routes
    Route::prefix('batch/templates')->name('batch.templates.')->group(function () {
        Route::get('/', [BatchTemplateController::class, 'index'])->name('index');
        Route::get('/create', [BatchTemplateController::class, 'create'])->name('create');
        Route::post('/', [BatchTemplateController::class, 'store'])->name('store');
        Route::get('/{template}', [BatchTemplateController::class, 'show'])->name('show');
        Route::get('/{template}/edit', [BatchTemplateController::class, 'edit'])->name('edit');
        Route::put('/{template}', [BatchTemplateController::class, 'update'])->name('update');
        Route::delete('/{template}', [BatchTemplateController::class, 'destroy'])->name('destroy');
        Route::post('/{template}/toggle-status', [BatchTemplateController::class, 'toggleStatus'])->name('toggle-status');
        Route::post('/{template}/duplicate', [BatchTemplateController::class, 'duplicate'])->name('duplicate');
        Route::get('/{template}/export', [BatchTemplateController::class, 'export'])->name('export');
    });
    
    // AJAX Routes for Templates
    Route::get('/api/batch/templates', [BatchTemplateController::class, 'getTemplates'])->name('api.batch.templates');
});

// Student Batch-Aware Course Routes
Route::prefix('student')->name('student.')->middleware(['auth:student'])->group(function () {
    
    // Enhanced Course Viewing with Batch Control
    Route::prefix('course/{courseId}')->name('course.')->group(function () {
        Route::get('/', [BatchAwareCourseController::class, 'viewCourse'])->name('view');
        Route::get('/lesson/{lessonId?}', [BatchAwareCourseController::class, 'viewCourse'])->name('lesson');
        
        // Batch-Aware Content Access
        Route::get('/lessons', [BatchAwareCourseController::class, 'getLessons'])->name('lessons');
        Route::get('/modules', [BatchAwareCourseController::class, 'getModules'])->name('modules');
        Route::get('/assignments', [BatchAwareCourseController::class, 'getAssignments'])->name('assignments');
        Route::get('/quizzes', [BatchAwareCourseController::class, 'getQuizzes'])->name('quizzes');
        
        // Individual Content Access with Batch Control
        Route::get('/lesson/{lessonId}/view', [BatchAwareCourseController::class, 'viewLesson'])->name('lesson.view');
        
        // Batch Information
        Route::get('/batch-info', [BatchAwareCourseController::class, 'getBatchInfo'])->name('batch-info');
    });
    
    // Access Control API
    Route::get('/api/check-access/{contentType}/{contentId}', [BatchAwareCourseController::class, 'checkAccess'])->name('api.check-access');
});

// API Routes for Batch System
Route::prefix('api')->name('api.')->middleware(['auth'])->group(function () {
    
    // Batch Content API
    Route::prefix('batch/{batch}')->name('batch.')->group(function () {
        Route::get('/content', function ($batchId) {
            $batch = \App\Models\Batch::findOrFail($batchId);
            return response()->json($batch->getAllContent());
        })->name('content');
        
        Route::get('/stats', function ($batchId) {
            $batch = \App\Models\Batch::findOrFail($batchId);
            return response()->json($batch->getContentStats());
        })->name('stats');
    });
    
    // Course Batches API
    Route::get('/course/{course}/batches', function ($courseId) {
        $batches = \App\Models\Batch::where('course_id', $courseId)
                                  ->with(['course'])
                                  ->orderBy('batch_number', 'desc')
                                  ->get();
        return response()->json($batches);
    })->name('course.batches');
});

// Middleware Routes for Batch Access Control
Route::middleware(['batch.access'])->group(function () {
    // These routes will automatically check batch-level access
    
    // Lesson Access with Batch Control
    Route::get('/lesson/{lesson}', function ($lesson) {
        // This route will be protected by batch access middleware
        return view('frontend.lesson.view', compact('lesson'));
    })->middleware('batch.access:lesson')->name('lesson.view.protected');
    
    // Assignment Access with Batch Control
    Route::get('/assignment/{assignment}', function ($assignment) {
        return view('frontend.assignment.view', compact('assignment'));
    })->middleware('batch.access:assignment')->name('assignment.view.protected');
    
    // Quiz Access with Batch Control
    Route::get('/quiz/{quiz}', function ($quiz) {
        return view('frontend.quiz.view', compact('quiz'));
    })->middleware('batch.access:quiz')->name('quiz.view.protected');
});

// Fallback Routes for Backward Compatibility
Route::prefix('legacy')->name('legacy.')->group(function () {
    // These routes provide backward compatibility for the old system
    
    Route::get('/course/{courseId}/lesson/{lessonId}', function ($courseId, $lessonId) {
        // Redirect to new batch-aware route
        return redirect()->route('student.course.lesson.view', [$courseId, $lessonId]);
    })->name('course.lesson');
    
    Route::get('/course/{courseId}', function ($courseId) {
        // Redirect to new batch-aware course view
        return redirect()->route('student.course.view', $courseId);
    })->name('course.view');
});
