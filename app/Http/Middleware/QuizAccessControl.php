<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\QuizAccessControlService;
use App\Models\Quiz;
use App\Models\Lesson;

class QuizAccessControl
{
    protected $accessControlService;

    public function __construct(QuizAccessControlService $accessControlService)
    {
        $this->accessControlService = $accessControlService;
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $type = 'quiz')
    {
        $student = auth()->guard('student')->user();

        if (!$student) {
            return redirect()->route('student.login')
                           ->with('error', 'Please login to access this content.');
        }

        switch ($type) {
            case 'quiz':
                return $this->handleQuizAccess($request, $next, $student);
            case 'lesson':
                return $this->handleLessonAccess($request, $next, $student);
            default:
                return $next($request);
        }
    }

    /**
     * Handle quiz access control.
     */
    protected function handleQuizAccess(Request $request, Closure $next, $student)
    {
        $quiz = $request->route('quiz');
        
        if (!$quiz instanceof Quiz) {
            abort(404, 'Quiz not found.');
        }

        $accessResult = $this->accessControlService->canStudentAccessQuiz($student, $quiz);

        if (!$accessResult['can_access']) {
            $redirectUrl = $accessResult['redirect_url'] ?? route('studentDashboard');

            return redirect($redirectUrl)
                         ->with('error', $accessResult['message']);
        }

        return $next($request);
    }

    /**
     * Handle lesson access control (considering quiz prerequisites).
     */
    protected function handleLessonAccess(Request $request, Closure $next, $student)
    {
        $lesson = $request->route('lesson') ?? $this->getLessonFromRequest($request);
        
        if (!$lesson instanceof Lesson) {
            abort(404, 'Lesson not found.');
        }

        // Check if lesson is accessible
        if (!$this->accessControlService->isLessonAccessible($student, $lesson)) {
            return redirect()->route('student.course.view', $lesson->course_id)
                           ->with('error', 'You must complete previous lessons and quizzes to access this lesson.');
        }

        // Check if there's a blocking quiz for the previous lesson
        $previousLesson = $this->getPreviousLesson($lesson);
        if ($previousLesson) {
            $accessCheck = $this->accessControlService->canAccessNextLesson($student, $previousLesson);
            if (!$accessCheck['can_access']) {
                $quiz = $accessCheck['required_quiz'];
                return redirect()->route('quiz.show', $quiz->id)
                               ->with('warning', $accessCheck['message']);
            }
        }

        return $next($request);
    }

    /**
     * Get lesson from request parameters.
     */
    protected function getLessonFromRequest(Request $request): ?Lesson
    {
        $lessonId = $request->route('lessonId') ?? $request->route('lesson_id');
        
        if ($lessonId) {
            return Lesson::find($lessonId);
        }

        return null;
    }

    /**
     * Get the previous lesson in sequence.
     */
    protected function getPreviousLesson(Lesson $lesson): ?Lesson
    {
        // First, try to find the previous day in the same module
        $previousLesson = Lesson::where('course_id', $lesson->course_id)
                               ->where('module_number', $lesson->module_number)
                               ->where('day_number', '<', $lesson->day_number)
                               ->where('is_active', true)
                               ->orderBy('day_number', 'desc')
                               ->first();

        if ($previousLesson) {
            return $previousLesson;
        }

        // If no previous day in current module, find last day of previous module
        return Lesson::where('course_id', $lesson->course_id)
                    ->where('module_number', '<', $lesson->module_number)
                    ->where('is_active', true)
                    ->orderBy('module_number', 'desc')
                    ->orderBy('day_number', 'desc')
                    ->first();
    }
}
