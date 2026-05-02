<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Assignment;
use App\Models\Quiz;
use App\Services\BatchAccessControlService;
use App\Services\ProgressTrackingService;
use Illuminate\Http\Request;

class BatchAwareCourseController extends Controller
{
    protected $batchAccessControl;
    protected $progressService;

    public function __construct(BatchAccessControlService $batchAccessControl, ProgressTrackingService $progressService)
    {
        $this->middleware('auth:student');
        $this->batchAccessControl = $batchAccessControl;
        $this->progressService = $progressService;
    }

    /**
     * Display course content based on student's batch enrollment.
     */
    public function viewCourse(Request $request, int $courseId, int $lessonId = null)
    {
        $student = auth()->guard('student')->user();
        $course = Course::findOrFail($courseId);

        // Get student's batch information
        $batchInfo = $this->batchAccessControl->getStudentBatchInfo($student, $courseId);
        
        if (!$batchInfo) {
            return redirect()->route('course.details', ['course' => $course->id, 'slug' => $course->slug])
                           ->with('error', 'You are not enrolled in any batch for this course.');
        }

        // Get all accessible content for the student's batch
        $accessibleContent = $this->batchAccessControl->getAllAccessibleContentForBatch($student, $courseId);
        
        // Get current lesson if specified
        $currentLesson = null;
        if ($lessonId) {
            $lessonAccess = $this->batchAccessControl->checkBatchLessonAccess($student, $lessonId);
            
            if (!$lessonAccess['has_access']) {
                return redirect()->route('student.course.view', $courseId)
                               ->with('error', 'You do not have access to this lesson in your current batch.');
            }
            
            $currentLesson = $lessonAccess['lesson'];
            $currentLesson->batch_lesson = $lessonAccess['batch_lesson'];
        } else {
            // Get first available lesson
            $firstLesson = $accessibleContent['lessons']->first();
            if ($firstLesson) {
                $currentLesson = $firstLesson;
            }
        }

        // Get progress data
        $progressData = $this->progressService->getCourseProgressData($courseId, $student->id);
        
        // Get batch-specific progress
        $batchProgressData = $this->getBatchProgressData($student, $batchInfo['batch'], $accessibleContent);

        return view('frontend.userPanel.student.batch-course-viewer', compact(
            'course',
            'currentLesson',
            'accessibleContent',
            'batchInfo',
            'progressData',
            'batchProgressData'
        ));
    }

    /**
     * Get lessons for a student's batch.
     */
    public function getLessons(Request $request, int $courseId)
    {
        $student = auth()->guard('student')->user();
        $lessons = $this->batchAccessControl->getAccessibleLessonsForBatch($student, $courseId);

        if ($request->expectsJson()) {
            return response()->json([
                'lessons' => $lessons->map(function ($lesson) {
                    return [
                        'id' => $lesson->id,
                        'title' => $lesson->batch_title,
                        'description' => $lesson->batch_description,
                        'module_number' => $lesson->module_number,
                        'day_number' => $lesson->day_number,
                        'duration_minutes' => $lesson->duration_minutes,
                        'is_locked' => $lesson->is_locked,
                        'batch_sort_order' => $lesson->batch_sort_order,
                        'available_from' => $lesson->batch_available_from,
                        'available_until' => $lesson->batch_available_until,
                    ];
                })
            ]);
        }

        return view('frontend.userPanel.student.batch-lessons', compact('lessons', 'courseId'));
    }

    /**
     * Get modules for a student's batch.
     */
    public function getModules(Request $request, int $courseId)
    {
        $student = auth()->guard('student')->user();
        $modules = $this->batchAccessControl->getAccessibleModulesForBatch($student, $courseId);

        if ($request->expectsJson()) {
            return response()->json([
                'modules' => $modules->map(function ($module) {
                    return [
                        'id' => $module->id,
                        'title' => $module->batch_title,
                        'description' => $module->batch_description,
                        'module_number' => $module->module_number,
                        'batch_sort_order' => $module->batch_sort_order,
                        'available_from' => $module->batch_available_from,
                        'available_until' => $module->batch_available_until,
                    ];
                })
            ]);
        }

        return view('frontend.userPanel.student.batch-modules', compact('modules', 'courseId'));
    }

    /**
     * Get assignments for a student's batch.
     */
    public function getAssignments(Request $request, int $courseId)
    {
        $student = auth()->guard('student')->user();
        $assignments = $this->batchAccessControl->getAccessibleAssignmentsForBatch($student, $courseId);

        if ($request->expectsJson()) {
            return response()->json([
                'assignments' => $assignments->map(function ($assignment) {
                    return [
                        'id' => $assignment->id,
                        'title' => $assignment->batch_title,
                        'description' => $assignment->batch_description,
                        'deadline' => $assignment->batch_deadline,
                        'mark' => $assignment->batch_mark,
                        'batch_sort_order' => $assignment->batch_sort_order,
                    ];
                })
            ]);
        }

        return view('frontend.userPanel.student.batch-assignments', compact('assignments', 'courseId'));
    }

    /**
     * Get quizzes for a student's batch.
     */
    public function getQuizzes(Request $request, int $courseId)
    {
        $student = auth()->guard('student')->user();
        $quizzes = $this->batchAccessControl->getAccessibleQuizzesForBatch($student, $courseId);

        if ($request->expectsJson()) {
            return response()->json([
                'quizzes' => $quizzes->map(function ($quiz) {
                    return [
                        'id' => $quiz->id,
                        'title' => $quiz->batch_title,
                        'description' => $quiz->batch_description,
                        'settings' => $quiz->batch_settings,
                        'batch_sort_order' => $quiz->batch_sort_order,
                        'available_from' => $quiz->batch_available_from,
                        'available_until' => $quiz->batch_available_until,
                    ];
                })
            ]);
        }

        return view('frontend.userPanel.student.batch-quizzes', compact('quizzes', 'courseId'));
    }

    /**
     * View a specific lesson (with batch access control).
     */
    public function viewLesson(Request $request, int $courseId, int $lessonId)
    {
        $student = auth()->guard('student')->user();
        
        // Check batch-level access
        $accessResult = $this->batchAccessControl->checkBatchLessonAccess($student, $lessonId);
        
        if (!$accessResult['has_access']) {
            return redirect()->route('student.course.view', $courseId)
                           ->with('error', 'You do not have access to this lesson in your current batch.');
        }

        $lesson = $accessResult['lesson'];
        $batchLesson = $accessResult['batch_lesson'];
        $batch = $accessResult['batch'];

        // Get lesson with batch customizations
        $lesson->batch_title = $batchLesson->effective_title;
        $lesson->batch_description = $batchLesson->effective_description;

        // Get all accessible lessons for navigation
        $accessibleLessons = $this->batchAccessControl->getAccessibleLessonsForBatch($student, $courseId);

        return view('frontend.userPanel.student.batch-lesson-view', compact(
            'lesson',
            'batchLesson',
            'batch',
            'accessibleLessons',
            'courseId'
        ));
    }

    /**
     * Check access to specific content.
     */
    public function checkAccess(Request $request, string $contentType, int $contentId)
    {
        $student = auth()->guard('student')->user();
        
        switch ($contentType) {
            case 'lesson':
                $result = $this->batchAccessControl->checkBatchLessonAccess($student, $contentId);
                break;
            case 'assignment':
                $result = $this->batchAccessControl->checkBatchAssignmentAccess($student, $contentId);
                break;
            case 'quiz':
                $result = $this->batchAccessControl->checkBatchQuizAccess($student, $contentId);
                break;
            default:
                return response()->json(['has_access' => false, 'reason' => 'invalid_content_type'], 400);
        }

        return response()->json($result);
    }

    /**
     * Get student's batch information.
     */
    public function getBatchInfo(Request $request, int $courseId)
    {
        $student = auth()->guard('student')->user();
        $batchInfo = $this->batchAccessControl->getStudentBatchInfo($student, $courseId);

        if (!$batchInfo) {
            return response()->json(['error' => 'Not enrolled in any batch'], 404);
        }

        return response()->json([
            'batch' => [
                'id' => $batchInfo['batch']->id,
                'name' => $batchInfo['batch']->name,
                'batch_number' => $batchInfo['batch']->batch_number,
                'description' => $batchInfo['batch']->description,
                'start_date' => $batchInfo['batch']->start_date,
                'end_date' => $batchInfo['batch']->end_date,
                'status' => $batchInfo['batch']->status,
                'is_active' => $batchInfo['batch']->is_active,
            ],
            'content_stats' => $batchInfo['content_stats'],
            'enrollment_date' => $batchInfo['enrollment']->created_at,
        ]);
    }

    /**
     * Get batch-specific progress data.
     */
    protected function getBatchProgressData($student, $batch, $accessibleContent)
    {
        $totalLessons = $accessibleContent['lessons']->count();
        $totalAssignments = $accessibleContent['assignments']->count();
        $totalQuizzes = $accessibleContent['quizzes']->count();

        // Calculate completed items (this would need to be implemented based on your progress tracking)
        $completedLessons = 0; // Implement based on your progress tracking
        $completedAssignments = 0; // Implement based on your assignment submissions
        $completedQuizzes = 0; // Implement based on your quiz attempts

        return [
            'total_lessons' => $totalLessons,
            'completed_lessons' => $completedLessons,
            'total_assignments' => $totalAssignments,
            'completed_assignments' => $completedAssignments,
            'total_quizzes' => $totalQuizzes,
            'completed_quizzes' => $completedQuizzes,
            'overall_progress' => $totalLessons > 0 ? ($completedLessons / $totalLessons) * 100 : 0,
        ];
    }
}
