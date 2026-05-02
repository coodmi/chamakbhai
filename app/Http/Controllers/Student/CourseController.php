<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\CourseProgress;
use App\Models\Lesson;
use App\Models\StudentCourses;
use App\Models\Course;
use App\Services\HomePageService;
use App\Services\SubscriptionService;
use App\Services\ProgressTrackingService;
use App\Services\BatchAccessControlService;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(HomePageService $homePageService, SubscriptionService $subscriptionService){
        $student = auth()->guard('student')->user();
        $student_id = $student->getAttribute('id');

        // Get purchased courses
        $buyCourses = StudentCourses::with('course')->where('student_id', $student_id)->get();

        // Check subscription status
        $subscriptionStatus = $subscriptionService->getSubscriptionStatus($student);

        // If student has active subscription, they have access to all courses
        $allCourses = collect();
        if ($subscriptionStatus['has_subscription']) {
            $allCourses = Course::with(['trainers', 'reviews', 'activeBatch'])->where('is_active', 1)->get();

            // Create virtual course access records for subscription-based access
            foreach ($allCourses as $course) {
                $existingPurchase = $buyCourses->where('course_id', $course->id)->first();
                if (!$existingPurchase) {
                    // Add course as accessible via subscription
                    $virtualCourse = new \stdClass();
                    $virtualCourse->id = null;
                    $virtualCourse->student_id = $student_id;
                    $virtualCourse->course_id = $course->id;
                    $virtualCourse->paid_amount = 0;
                    $virtualCourse->access_type = 'subscription';
                    $virtualCourse->course = $course;
                    $virtualCourse->created_at = now();
                    $virtualCourse->updated_at = now();

                    $buyCourses->push($virtualCourse);
                }
            }
        }

        $data = [
            'courses' => $homePageService->courses()
        ];

        return view('frontend.userPanel.student.courses', compact('buyCourses', 'data', 'subscriptionStatus'));
    }

    public function store($courseId, $price) 
    {
        $studentGuard = auth()->guard('student');

        if (!$studentGuard->check()) {
            return redirect()->to('/student-login')->with('error', 'Please log in as a student first.');
        }

        $studentId = $studentGuard->id();

        // Check if the student already purchased the course
        $alreadyPurchased = StudentCourses::where('student_id', $studentId)
            ->where('course_id', $courseId)
            ->exists();

        if ($alreadyPurchased) {
            return redirect()->back()->with('error', 'You have already purchased this course.');
        }

        // Create new purchase record
        $enrollment = StudentCourses::create([
            'student_id' => $studentId,
            'paid_amount' => $price,
            'course_id' => $courseId
        ]);

        // Assign to active batch
        try {
            $batchService = app(\App\Services\BatchService::class);
            $batchService->assignEnrollmentToBatch($enrollment);
        } catch (\Exception $e) {
            // If batch assignment fails, still allow enrollment but log the error
            \Log::warning('Failed to assign enrollment to batch: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Course purchased successfully.');
    }




    public function lessonVideos($id, $courseId)
    {
        $student = auth()->guard('student')->user();

        // Check if student has access to this course
        $hasAccess = false;

        // Check if purchased individually
        $purchasedCourse = StudentCourses::where('student_id', $student->id)
                                       ->where('course_id', $courseId)
                                       ->exists();

        // Check if has subscription access
        $hasSubscription = $student->hasActiveSubscription();

        $hasAccess = $purchasedCourse || $hasSubscription;

        if (!$hasAccess) {
            return redirect()->route('subscriptions.plans')
                           ->with('error', 'You need to purchase this course or have an active subscription to access lessons.');
        }

        $lessonVideo = Lesson::with('course')->where('id', $id)->where('course_id', $courseId)->first();
        $lessons = Lesson::with('topics', 'progress')->where('course_id', $courseId)->orderBy('module_number', 'asc')->get();

        return view('frontend.userPanel.student.lesson-videos', compact('lessonVideo', 'lessons'));
    }

    public function courseCertificate()
    {
        return view('frontend.userPanel.student.certificates');
    }

    public function studentProfile()
    {
        $authStudent = auth()->guard('student')->user();
        return view('frontend.userPanel.student.profile', compact('authStudent'));
    }

    public function topicComplete(ProgressTrackingService $progressService, $id)
    {
        $student = auth()->guard('student')->user();

        try {
            $progressService->markLessonCompleted($student->getAttribute('id'), $id);
            return response()->json(['status' => 'completed']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Failed to mark lesson as complete'], 500);
        }
    }

    /**
     * Enhanced course viewing page with modern design
     */
    public function viewCourse(ProgressTrackingService $progressService, $courseId, $lessonId = null)
    {
        $student = auth()->guard('student')->user();

        // If accessing a specific lesson, check if it's free first
        if ($lessonId) {
            $lesson = Lesson::find($lessonId);

            if ($lesson && !($lesson->is_locked ?? true)) {
                // This is a free lesson - allow access for any logged-in user
                // Skip the general course access check and proceed directly
                $hasAccess = true;
                $accessType = 'free_lesson';
            }
        }

        // If not accessing a free lesson, check general course access
        if (!isset($hasAccess) || !$hasAccess) {
            $hasAccess = false;
            $accessType = null;

            // Check subscription access
            if ($student && $student->hasActiveSubscription()) {
                $hasAccess = true;
                $accessType = 'subscription';
            }

            // Check direct purchase
            $purchasedCourse = StudentCourses::where('student_id', $student->getAttribute('id'))
                ->where('course_id', $courseId)
                ->first();

            if ($purchasedCourse) {
                $hasAccess = true;
                $accessType = 'purchase';
            }

            if (!$hasAccess) {
                $course = Course::find($courseId);
                return redirect()->route('course.details', ['course' => $course->id, 'slug' => $course->slug])
                    ->with('error', 'You need to purchase this course or get a subscription to access it.');
            }
        }

        // Get comprehensive progress data using the service
        $progressData = $progressService->getCourseProgressData($courseId, $student->getAttribute('id'));

        // Get quiz progress data
        $quizProgressData = $this->getQuizProgressData($courseId, $student->getAttribute('id'));

        // Get course with relationships including quizzes
        $course = Course::with([
            'lessons' => function($query) {
                $query->where('is_active', true)
                      ->orderBy('module_number', 'asc')
                      ->orderBy('day_number', 'asc');
            },
            'lessons.topics',
            'lessons.quiz' => function($query) {
                $query->where('is_active', true);
            },
            'modules' => function($query) {
                $query->active()->ordered();
            },
            'trainers.trainer',
            'reviews',
            'quizzes' => function($query) {
                $query->where('is_active', true)->orderBy('sort_order');
            }
        ])->findOrFail($courseId);

        // Get current lesson or first accessible lesson
        $currentLesson = null;
        if ($lessonId) {
            $currentLesson = $course->lessons->where('id', $lessonId)->first();
        }

        if (!$currentLesson) {
            // Use the next lesson from progress service
            if ($progressData['next_lesson']) {
                $currentLesson = $course->lessons->where('id', $progressData['next_lesson']['id'])->first();
            }
        }

        // Check if current lesson is accessible
        if ($currentLesson && !$currentLesson->isAccessibleTo($student)) {
            return redirect()->route('student.course.view', $courseId)
                ->with('error', 'This lesson requires course purchase to access.');
        }

        // Extract completed lesson IDs from progress data for template compatibility
        $completedLessons = collect($progressData['lesson_progress'])
            ->where('is_completed', true)
            ->pluck('lesson_id')
            ->toArray();

        return view('frontend.userPanel.student.course-viewer', compact(
            'course',
            'currentLesson',
            'progressData',
            'quizProgressData',
            'accessType',
            'student',
            'completedLessons'
        ));
    }

    /**
     * Check lesson access for AJAX requests
     */
    public function checkLessonAccess($lessonId)
    {
        $student = auth()->guard('student')->user();

        if (!$student) {
            return response()->json([
                'has_access' => false,
                'message' => 'Please login to access this lesson.',
                'redirect_url' => route('student.login')
            ]);
        }

        $lesson = Lesson::with('course')->find($lessonId);

        if (!$lesson) {
            return response()->json([
                'has_access' => false,
                'message' => 'Lesson not found.'
            ], 404);
        }

        $hasAccess = $lesson->isAccessibleTo($student);

        return response()->json([
            'has_access' => $hasAccess,
            'is_locked' => $lesson->is_locked ?? false,
            'lesson_title' => $lesson->topics->first()->topic_name ?? 'Lesson ' . $lesson->day_number,
            'course_title' => $lesson->course->title,
            'message' => $hasAccess ? 'Access granted' : 'This lesson requires course purchase or subscription.',
            'purchase_url' => $hasAccess ? null : route('course.details', ['course' => $lesson->course->id, 'slug' => $lesson->course->slug])
        ]);
    }

    /**
     * Get course access information
     */
    public function checkCourseAccess($courseId)
    {
        $student = auth()->guard('student')->user();

        if (!$student) {
            return response()->json([
                'has_access' => false,
                'access_type' => null,
                'message' => 'Please login to access this course.',
                'redirect_url' => route('student.login')
            ]);
        }

        $course = Course::find($courseId);

        if (!$course) {
            return response()->json([
                'has_access' => false,
                'message' => 'Course not found.'
            ], 404);
        }

        $hasSubscription = $student->hasActiveSubscription();
        $hasPurchased = StudentCourses::where('student_id', $student->getAttribute('id'))
            ->where('course_id', $courseId)
            ->exists();

        $hasAccess = $hasSubscription || $hasPurchased;
        $accessType = $hasSubscription ? 'subscription' : ($hasPurchased ? 'purchase' : null);

        return response()->json([
            'has_access' => $hasAccess,
            'access_type' => $accessType,
            'has_subscription' => $hasSubscription,
            'has_purchased' => $hasPurchased,
            'course_title' => $course->title,
            'message' => $hasAccess ? 'Access granted' : 'This course requires purchase or subscription.',
            'purchase_url' => $hasAccess ? null : route('course.details', ['course' => $course->id, 'slug' => $course->slug])
        ]);
    }

    /**
     * Get quiz progress data for a course and student.
     */
    private function getQuizProgressData($courseId, $studentId)
    {
        $quizzes = \App\Models\Quiz::where('course_id', $courseId)
                                  ->where('is_active', true)
                                  ->with(['lesson', 'questions'])
                                  ->orderBy('sort_order')
                                  ->get();

        $quizProgress = [];

        foreach ($quizzes as $quiz) {
            $progress = \App\Models\QuizProgress::where('student_id', $studentId)
                                               ->where('quiz_id', $quiz->id)
                                               ->first();

            $canTakeQuiz = $quiz->canStudentTakeQuiz(\App\Models\Student::find($studentId));

            $quizProgress[] = [
                'quiz_id' => $quiz->id,
                'quiz_title' => $quiz->title,
                'lesson_id' => $quiz->lesson_id,
                'lesson_title' => $quiz->lesson ? "Module {$quiz->lesson->module_number} - Day {$quiz->lesson->day_number}" : 'Course Level',
                'is_completed' => $progress ? $progress->is_completed : false,
                'is_passed' => $progress ? $progress->is_passed : false,
                'best_score' => $progress ? $progress->best_score : 0,
                'attempts_count' => $progress ? $progress->attempts_count : 0,
                'max_attempts' => $quiz->max_attempts,
                'passing_score' => $quiz->passing_score,
                'can_take_quiz' => $canTakeQuiz,
                'questions_count' => $quiz->questions()->count(),
                'time_limit_minutes' => $quiz->time_limit_minutes,
                'last_attempt_at' => $progress ? $progress->last_attempt_at : null,
            ];
        }

        return $quizProgress;
    }

    /**
     * Get comprehensive quiz dashboard data for a student.
     */
    public function getQuizDashboardData($studentId)
    {
        $progressTrackingService = app(\App\Services\QuizProgressTrackingService::class);
        $student = \App\Models\Student::find($studentId);

        if (!$student) {
            return [];
        }

        // Get enrolled courses
        $enrolledCourses = $student->studentCourses()->with('course')->get()->pluck('course');

        // Add subscription courses if student has active subscription
        if ($student->hasActiveSubscription()) {
            $allCourses = \App\Models\Course::where('is_active', true)->get();
            $enrolledCourses = $enrolledCourses->merge($allCourses)->unique('id');
        }

        $dashboardData = [
            'total_courses' => $enrolledCourses->count(),
            'total_quizzes' => 0,
            'passed_quizzes' => 0,
            'failed_quizzes' => 0,
            'pending_quizzes' => 0,
            'average_score' => 0,
            'total_attempts' => 0,
            'recent_attempts' => [],
            'course_progress' => [],
            'upcoming_quizzes' => [],
            'performance_analytics' => null,
        ];

        $allQuizzes = collect();
        $allAttempts = collect();

        foreach ($enrolledCourses as $course) {
            $courseQuizzes = $course->quizzes()->where('is_active', true)->get();
            $allQuizzes = $allQuizzes->merge($courseQuizzes);

            $courseStats = $progressTrackingService->getCourseProgressStatistics($student, $course);
            $dashboardData['course_progress'][] = $courseStats;
        }

        // Calculate overall statistics
        $dashboardData['total_quizzes'] = $allQuizzes->count();

        foreach ($allQuizzes as $quiz) {
            $progress = \App\Models\QuizProgress::where('student_id', $studentId)
                                               ->where('quiz_id', $quiz->id)
                                               ->first();

            if ($progress) {
                if ($progress->is_passed) {
                    $dashboardData['passed_quizzes']++;
                } else {
                    $dashboardData['failed_quizzes']++;
                }
            } else {
                $dashboardData['pending_quizzes']++;
            }

            $quizAttempts = $quiz->attemptsForStudent($studentId)->completed()->get();
            $allAttempts = $allAttempts->merge($quizAttempts);
        }

        $dashboardData['total_attempts'] = $allAttempts->count();
        $dashboardData['average_score'] = $allAttempts->count() > 0 ? round($allAttempts->avg('score'), 2) : 0;

        // Get recent attempts (last 5)
        $dashboardData['recent_attempts'] = $allAttempts->sortByDesc('completed_at')
                                                       ->take(5)
                                                       ->map(function ($attempt) {
                                                           return [
                                                               'quiz_title' => $attempt->quiz->title,
                                                               'course_title' => $attempt->quiz->course->title,
                                                               'score' => $attempt->score,
                                                               'is_passed' => $attempt->is_passed,
                                                               'completed_at' => $attempt->completed_at,
                                                               'quiz_id' => $attempt->quiz_id,
                                                           ];
                                                       })
                                                       ->values()
                                                       ->toArray();

        // Get upcoming quizzes (accessible but not taken)
        $upcomingQuizzes = [];
        foreach ($allQuizzes as $quiz) {
            if ($quiz->canStudentTakeQuiz($student)) {
                $progress = \App\Models\QuizProgress::where('student_id', $studentId)
                                                   ->where('quiz_id', $quiz->id)
                                                   ->first();

                if (!$progress || !$progress->is_passed) {
                    $upcomingQuizzes[] = [
                        'quiz_id' => $quiz->id,
                        'quiz_title' => $quiz->title,
                        'course_title' => $quiz->course->title,
                        'questions_count' => $quiz->questions()->count(),
                        'passing_score' => $quiz->passing_score,
                        'time_limit_minutes' => $quiz->time_limit_minutes,
                        'attempts_used' => $progress ? $progress->attempts_count : 0,
                        'max_attempts' => $quiz->max_attempts,
                    ];
                }
            }
        }

        $dashboardData['upcoming_quizzes'] = collect($upcomingQuizzes)->take(5)->toArray();

        // Get performance analytics
        $dashboardData['performance_analytics'] = $progressTrackingService->getQuizPerformanceAnalytics($student);

        return $dashboardData;
    }

    /**
     * Enhanced course viewing with batch-aware access control.
     */
    public function viewCourseWithBatchControl(BatchAccessControlService $batchAccessControl, ProgressTrackingService $progressService, $courseId, $lessonId = null)
    {
        $student = auth()->guard('student')->user();
        $course = Course::findOrFail($courseId);

        // Get student's batch information
        $batchInfo = $batchAccessControl->getStudentBatchInfo($student, $courseId);

        if (!$batchInfo) {
            // Fallback to original access control for backward compatibility
            return $this->viewCourse($progressService, $courseId, $lessonId);
        }

        // Get batch-specific accessible content
        $accessibleContent = $batchAccessControl->getAllAccessibleContentForBatch($student, $courseId);

        // Get current lesson if specified
        $currentLesson = null;
        if ($lessonId) {
            $lessonAccess = $batchAccessControl->checkBatchLessonAccess($student, $lessonId);

            if (!$lessonAccess['has_access']) {
                return redirect()->route('student.course.view', $courseId)
                               ->with('error', 'You do not have access to this lesson in your current batch.');
            }

            $currentLesson = $lessonAccess['lesson'];
            // Add batch-specific customizations
            $currentLesson->batch_title = $lessonAccess['batch_lesson']->effective_title;
            $currentLesson->batch_description = $lessonAccess['batch_lesson']->effective_description;
        } else {
            // Get first available lesson
            $firstLesson = $accessibleContent['lessons']->first();
            if ($firstLesson) {
                $currentLesson = $firstLesson;
            }
        }

        // Get progress data
        $progressData = $progressService->getCourseProgressData($courseId, $student->id);

        // Get quiz progress data
        $quizProgressData = $progressService->getQuizProgressData($courseId, $student->id);

        // Filter lessons to only show batch-accessible ones
        $lessons = $accessibleContent['lessons'];
        $modules = $accessibleContent['modules'];
        $assignments = $accessibleContent['assignments'];
        $quizzes = $accessibleContent['quizzes'];

        // Get completed lesson IDs for progress tracking
        $completedLessons = $progressData['completed_lesson_ids'] ?? [];

        return view('frontend.userPanel.student.course-viewer', compact(
            'course',
            'currentLesson',
            'progressData',
            'quizProgressData',
            'student',
            'completedLessons',
            'lessons',
            'modules',
            'assignments',
            'quizzes',
            'batchInfo'
        ));
    }

    /**
     * Check lesson access with batch control.
     */
    public function checkLessonAccessWithBatch(BatchAccessControlService $batchAccessControl, $lessonId)
    {
        $student = auth()->guard('student')->user();

        if (!$student) {
            return response()->json([
                'has_access' => false,
                'message' => 'Please login to access this lesson.',
                'redirect_url' => route('student.login')
            ]);
        }

        // Use batch-aware access control
        $accessResult = $batchAccessControl->checkBatchLessonAccess($student, $lessonId);

        if (!$accessResult['has_access']) {
            $lesson = $accessResult['lesson'] ?? null;
            $course = $lesson ? $lesson->course : null;

            return response()->json([
                'has_access' => false,
                'message' => $this->getAccessDeniedMessage($accessResult['reason'], $accessResult),
                'reason' => $accessResult['reason'],
                'purchase_url' => $course ? route('course.details', ['course' => $course->id, 'slug' => $course->slug]) : null
            ]);
        }

        $lesson = $accessResult['lesson'];
        $batchLesson = $accessResult['batch_lesson'];

        return response()->json([
            'has_access' => true,
            'lesson_title' => $batchLesson->effective_title,
            'lesson_description' => $batchLesson->effective_description,
            'course_title' => $lesson->course->title,
            'message' => 'Access granted',
            'batch_info' => [
                'batch_name' => $accessResult['batch']->name,
                'batch_number' => $accessResult['batch']->batch_number,
            ]
        ]);
    }

    /**
     * Get access denied message based on reason.
     */
    protected function getAccessDeniedMessage(string $reason, array $accessResult): string
    {
        switch ($reason) {
            case 'lesson_not_found':
                return 'Lesson not found.';
            case 'not_enrolled_in_batch':
                return 'You are not enrolled in any batch for this course.';
            case 'lesson_not_in_batch':
                return 'This lesson is not available in your current batch.';
            case 'lesson_not_available':
                $availableFrom = $accessResult['available_from'] ?? null;
                $availableUntil = $accessResult['available_until'] ?? null;

                if ($availableFrom && now()->toDateString() < $availableFrom) {
                    return "This lesson will be available from {$availableFrom}.";
                }

                if ($availableUntil && now()->toDateString() > $availableUntil) {
                    return "This lesson was available until {$availableUntil}.";
                }

                return 'This lesson is currently not available.';
            default:
                return 'You do not have access to this lesson.';
        }
    }
}
