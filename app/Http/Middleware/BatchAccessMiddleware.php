<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\BatchAccessControlService;
use App\Models\Lesson;
use App\Models\Assignment;
use App\Models\Quiz;

class BatchAccessMiddleware
{
    protected $batchAccessControl;

    public function __construct(BatchAccessControlService $batchAccessControl)
    {
        $this->batchAccessControl = $batchAccessControl;
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $contentType = null)
    {
        $student = auth()->guard('student')->user();

        if (!$student) {
            return redirect()->route('student.login')
                           ->with('error', 'Please login to access this content.');
        }

        // Check access based on content type and ID from route parameters
        $accessResult = $this->checkContentAccess($request, $student, $contentType);

        if (!$accessResult['has_access']) {
            return $this->handleAccessDenied($accessResult, $request);
        }

        // Add batch information to the request for use in controllers
        $request->merge([
            'batch_access_info' => $accessResult,
            'student_batch' => $accessResult['batch'] ?? null,
        ]);

        return $next($request);
    }

    /**
     * Check content access based on the content type.
     */
    protected function checkContentAccess(Request $request, $student, ?string $contentType): array
    {
        switch ($contentType) {
            case 'lesson':
                $lessonId = $request->route('lesson') ?? $request->route('id');
                if ($lessonId instanceof Lesson) {
                    $lessonId = $lessonId->id;
                }
                return $this->batchAccessControl->checkBatchLessonAccess($student, $lessonId);

            case 'assignment':
                $assignmentId = $request->route('assignment') ?? $request->route('id');
                if ($assignmentId instanceof Assignment) {
                    $assignmentId = $assignmentId->id;
                }
                return $this->batchAccessControl->checkBatchAssignmentAccess($student, $assignmentId);

            case 'quiz':
                $quizId = $request->route('quiz') ?? $request->route('id');
                if ($quizId instanceof Quiz) {
                    $quizId = $quizId->id;
                }
                return $this->batchAccessControl->checkBatchQuizAccess($student, $quizId);

            default:
                // For general course access, check if student has batch enrollment
                $courseId = $request->route('courseId') ?? $request->route('course_id');
                if (!$courseId) {
                    return ['has_access' => false, 'reason' => 'no_course_specified'];
                }

                $batchInfo = $this->batchAccessControl->getStudentBatchInfo($student, $courseId);
                
                if (!$batchInfo) {
                    return ['has_access' => false, 'reason' => 'not_enrolled_in_batch'];
                }

                return [
                    'has_access' => true,
                    'reason' => 'batch_enrollment',
                    'batch' => $batchInfo['batch'],
                    'enrollment' => $batchInfo['enrollment'],
                ];
        }
    }

    /**
     * Handle access denied scenarios.
     */
    protected function handleAccessDenied(array $accessResult, Request $request)
    {
        $reason = $accessResult['reason'];
        $message = $this->getAccessDeniedMessage($reason, $accessResult);

        // For AJAX requests, return JSON response
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $message,
                'reason' => $reason,
                'redirect_url' => $this->getRedirectUrl($accessResult, $request),
            ], 403);
        }

        // For regular requests, redirect with error message
        return redirect($this->getRedirectUrl($accessResult, $request))
                      ->with('error', $message);
    }

    /**
     * Get appropriate error message based on access denial reason.
     */
    protected function getAccessDeniedMessage(string $reason, array $accessResult): string
    {
        switch ($reason) {
            case 'lesson_not_found':
            case 'assignment_not_found':
            case 'quiz_not_found':
                return 'The requested content was not found.';

            case 'not_enrolled_in_batch':
                return 'You are not enrolled in any batch for this course. Please contact support.';

            case 'lesson_not_in_batch':
            case 'assignment_not_in_batch':
            case 'quiz_not_in_batch':
                return 'This content is not available in your current batch.';

            case 'lesson_not_available':
            case 'assignment_not_available':
            case 'quiz_not_available':
                $availableFrom = $accessResult['available_from'] ?? null;
                $availableUntil = $accessResult['available_until'] ?? null;
                
                if ($availableFrom && now()->toDateString() < $availableFrom) {
                    return "This content will be available from {$availableFrom}.";
                }
                
                if ($availableUntil && now()->toDateString() > $availableUntil) {
                    return "This content was available until {$availableUntil}.";
                }
                
                return 'This content is currently not available.';

            default:
                return 'You do not have access to this content.';
        }
    }

    /**
     * Get appropriate redirect URL based on access denial reason.
     */
    protected function getRedirectUrl(array $accessResult, Request $request): string
    {
        // If we have course information, redirect to course page
        if (isset($accessResult['lesson'])) {
            $course = $accessResult['lesson']->course;
            return route('course.details', ['course' => $course->id, 'slug' => $course->slug]);
        }

        if (isset($accessResult['assignment'])) {
            $course = $accessResult['assignment']->course;
            return route('course.details', ['course' => $course->id, 'slug' => $course->slug]);
        }

        if (isset($accessResult['quiz'])) {
            $course = $accessResult['quiz']->course;
            return route('course.details', ['course' => $course->id, 'slug' => $course->slug]);
        }

        // Default redirect to student dashboard
        return route('student.dashboard');
    }
}
