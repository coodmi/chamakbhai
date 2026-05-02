<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizAnswer;
use App\Models\UserQuizAttempt;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\CourseTrainer;
use App\Models\Student;
use App\Services\QuizService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class QuizController extends Controller
{
    protected $quizService;

    public function __construct(QuizService $quizService)
    {
        $this->middleware('auth:trainer');
        $this->quizService = $quizService;
    }

    /**
     * Display a listing of quizzes for trainer's assigned courses.
     */
    public function index(Request $request)
    {
        $trainer = Auth::guard('trainer')->user();
        
        // Get trainer's assigned course IDs
        $trainerCourseIds = CourseTrainer::where('trainer_id', $trainer->id)
            ->pluck('course_id')
            ->toArray();

        if (empty($trainerCourseIds)) {
            return view('frontend.userPanel.trainer.quiz.index', [
                'quizzes' => collect(),
                'courses' => collect(),
                'stats' => [
                    'total_quizzes' => 0,
                    'active_quizzes' => 0,
                    'total_attempts' => 0,
                    'average_score' => 0
                ]
            ]);
        }

        $query = Quiz::with(['course', 'lesson', 'attempts'])
            ->whereIn('course_id', $trainerCourseIds);

        // Filter by course if provided
        if ($request->has('course_id') && $request->course_id) {
            $query->where('course_id', $request->course_id);
        }

        // Filter by status if provided
        if ($request->has('status') && $request->status !== '') {
            $query->where('is_active', $request->status);
        }

        // Search by title
        if ($request->has('search') && $request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $quizzes = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Get trainer's courses for filter dropdown
        $courses = Course::whereIn('id', $trainerCourseIds)
            ->where('is_active', 1)
            ->get();

        // Calculate statistics
        $stats = $this->calculateQuizStats($trainerCourseIds);

        return view('frontend.userPanel.trainer.quiz.index', compact('quizzes', 'courses', 'stats'));
    }

    /**
     * Show the form for creating a new quiz.
     */
    public function create()
    {
        $trainer = Auth::guard('trainer')->user();
        
        // Get trainer's assigned courses
        $trainerCourseIds = CourseTrainer::where('trainer_id', $trainer->id)
            ->pluck('course_id')
            ->toArray();

        $courses = Course::whereIn('id', $trainerCourseIds)
            ->where('is_active', 1)
            ->get();

        if ($courses->isEmpty()) {
            return redirect()->route('trainer.quiz.index')
                ->with('error', 'You need to be assigned to at least one course to create quizzes.');
        }

        return view('frontend.userPanel.trainer.quiz.create', compact('courses'));
    }

    /**
     * Store a newly created quiz in storage.
     */
    public function store(Request $request)
    {
        $trainer = Auth::guard('trainer')->user();
        
        // Validate that the course belongs to the trainer
        $trainerCourseIds = CourseTrainer::where('trainer_id', $trainer->id)
            ->pluck('course_id')
            ->toArray();

        $validator = Validator::make($request->all(), [
            'course_id' => ['required', 'exists:courses,id', Rule::in($trainerCourseIds)],
            'lesson_id' => 'nullable|exists:lessons,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'time_limit_minutes' => 'nullable|integer|min:1|max:300',
            'max_attempts' => 'nullable|integer|min:1|max:10',
            'passing_score' => 'required|integer|min:1|max:100',
            'randomize_questions' => 'boolean',
            'show_results_immediately' => 'boolean',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Validate lesson belongs to selected course if provided
        if ($request->lesson_id) {
            $lesson = Lesson::where('id', $request->lesson_id)
                ->where('course_id', $request->course_id)
                ->first();
            
            if (!$lesson) {
                return redirect()->back()
                    ->with('error', 'Selected lesson does not belong to the selected course.')
                    ->withInput();
            }
        }

        try {
            $quiz = $this->quizService->store($request->all());
            
            return redirect()->route('trainer.quiz.show', $quiz->id)
                ->with('success', 'Quiz created successfully! You can now add questions to your quiz.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error creating quiz: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified quiz.
     */
    public function show(Quiz $quiz)
    {
        $this->authorizeQuizAccess($quiz);
        
        $quiz->load(['course', 'lesson', 'questions.answers', 'attempts.student']);
        
        // Get quiz statistics
        $stats = [
            'total_questions' => $quiz->questions->count(),
            'total_attempts' => $quiz->attempts->count(),
            'unique_students' => $quiz->attempts->pluck('student_id')->unique()->count(),
            'average_score' => $quiz->attempts->avg('score') ?? 0,
            'pass_rate' => $quiz->attempts->count() > 0 
                ? ($quiz->attempts->where('is_passed', true)->count() / $quiz->attempts->count()) * 100 
                : 0,
        ];

        return view('frontend.userPanel.trainer.quiz.show', compact('quiz', 'stats'));
    }

    /**
     * Show the form for editing the specified quiz.
     */
    public function edit(Quiz $quiz)
    {
        $this->authorizeQuizAccess($quiz);
        
        $trainer = Auth::guard('trainer')->user();
        
        // Get trainer's assigned courses
        $trainerCourseIds = CourseTrainer::where('trainer_id', $trainer->id)
            ->pluck('course_id')
            ->toArray();

        $courses = Course::whereIn('id', $trainerCourseIds)
            ->where('is_active', 1)
            ->get();

        // Get lessons for the selected course
        $lessons = [];
        if ($quiz->course_id) {
            $lessons = Lesson::where('course_id', $quiz->course_id)
                ->where('is_active', 1)
                ->orderBy('module_number')
                ->orderBy('day_number')
                ->get();
        }

        return view('frontend.userPanel.trainer.quiz.edit', compact('quiz', 'courses', 'lessons'));
    }

    /**
     * Update the specified quiz in storage.
     */
    public function update(Request $request, Quiz $quiz)
    {
        $this->authorizeQuizAccess($quiz);
        
        $trainer = Auth::guard('trainer')->user();
        
        // Validate that the course belongs to the trainer
        $trainerCourseIds = CourseTrainer::where('trainer_id', $trainer->id)
            ->pluck('course_id')
            ->toArray();

        $validator = Validator::make($request->all(), [
            'course_id' => ['required', 'exists:courses,id', Rule::in($trainerCourseIds)],
            'lesson_id' => 'nullable|exists:lessons,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'time_limit_minutes' => 'nullable|integer|min:1|max:300',
            'max_attempts' => 'nullable|integer|min:1|max:10',
            'passing_score' => 'required|integer|min:1|max:100',
            'randomize_questions' => 'boolean',
            'show_results_immediately' => 'boolean',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Validate lesson belongs to selected course if provided
        if ($request->lesson_id) {
            $lesson = Lesson::where('id', $request->lesson_id)
                ->where('course_id', $request->course_id)
                ->first();
            
            if (!$lesson) {
                return redirect()->back()
                    ->with('error', 'Selected lesson does not belong to the selected course.')
                    ->withInput();
            }
        }

        try {
            $quiz->update([
                'course_id' => $request->course_id,
                'lesson_id' => $request->lesson_id,
                'title' => $request->title,
                'description' => $request->description,
                'time_limit_minutes' => $request->time_limit_minutes,
                'max_attempts' => $request->max_attempts ?? 3,
                'passing_score' => $request->passing_score,
                'randomize_questions' => $request->has('randomize_questions'),
                'show_results_immediately' => $request->has('show_results_immediately'),
                'is_active' => $request->has('is_active'),
            ]);
            
            return redirect()->route('trainer.quiz.show', $quiz->id)
                ->with('success', 'Quiz updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating quiz: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified quiz from storage.
     */
    public function destroy(Quiz $quiz)
    {
        $this->authorizeQuizAccess($quiz);

        try {
            // Check if quiz has attempts
            if ($quiz->attempts()->count() > 0) {
                return redirect()->back()
                    ->with('error', 'Cannot delete quiz that has student attempts. Please deactivate it instead.');
            }

            $quiz->delete();

            return redirect()->route('trainer.quiz.index')
                ->with('success', 'Quiz deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error deleting quiz: ' . $e->getMessage());
        }
    }

    /**
     * Show quiz questions management page.
     */
    public function questions(Quiz $quiz)
    {
        $this->authorizeQuizAccess($quiz);

        $quiz->load(['course', 'lesson', 'questions.answers']);

        return view('frontend.userPanel.trainer.quiz.questions', compact('quiz'));
    }

    /**
     * Store a new question for the quiz.
     */
    public function storeQuestion(Request $request, Quiz $quiz)
    {
        $this->authorizeQuizAccess($quiz);

        $validator = Validator::make($request->all(), [
            'question' => 'required|string|max:1000',
            'type' => 'required|in:multiple_choice,true_false',
            'points' => 'required|integer|min:1|max:100',
            'answers' => 'required|array|min:2',
            'answers.*' => 'required|string|max:255',
            'correct_answers' => 'required|array|min:1',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::transaction(function () use ($request, $quiz) {
                // Create the question
                $question = QuizQuestion::create([
                    'quiz_id' => $quiz->id,
                    'question' => $request->question,
                    'type' => $request->type,
                    'points' => $request->points,
                    'sort_order' => $quiz->questions()->count() + 1,
                    'is_active' => true,
                ]);

                // Create answers
                foreach ($request->answers as $index => $answerText) {
                    if (trim($answerText) !== '') {
                        QuizAnswer::create([
                            'question_id' => $question->id,
                            'answer' => trim($answerText),
                            'is_correct' => in_array($index, $request->correct_answers),
                            'sort_order' => $index + 1,
                        ]);
                    }
                }
            });

            return redirect()->route('trainer.quiz.questions', $quiz->id)
                ->with('success', 'Question added successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error adding question: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Get question data for editing.
     */
    public function editQuestion(Quiz $quiz, QuizQuestion $question)
    {
        try {
            $this->authorizeQuizAccess($quiz);

            if ($question->quiz_id !== $quiz->id) {
                return response()->json(['success' => false, 'message' => 'Question does not belong to this quiz.'], 403);
            }

            $question->load('answers');

            // Check if partial view exists
            if (!view()->exists('frontend.userPanel.trainer.quiz.partials.edit-question-form')) {
                return response()->json(['success' => false, 'message' => 'Edit form template not found.'], 500);
            }

            $html = view('frontend.userPanel.trainer.quiz.partials.edit-question-form', compact('question'))->render();

            return response()->json(['success' => true, 'html' => $html]);
        } catch (\Exception $e) {
            \Log::error('Error in editQuestion: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Server error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Update the specified question.
     */
    public function updateQuestion(Request $request, Quiz $quiz, QuizQuestion $question)
    {
        try {
            $this->authorizeQuizAccess($quiz);

            if ($question->quiz_id !== $quiz->id) {
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'message' => 'Question does not belong to this quiz.'], 403);
                }
                return redirect()->back()->with('error', 'Question does not belong to this quiz.');
            }

            $validator = Validator::make($request->all(), [
                'question' => 'required|string|max:1000',
                'points' => 'required|integer|min:1|max:100',
                'answers' => 'required|array|min:2',
                'answers.*' => 'required|string|max:255',
                'correct_answers' => 'required|array|min:1',
            ]);

            if ($validator->fails()) {
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'message' => 'Validation failed.', 'errors' => $validator->errors()], 422);
                }
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            DB::transaction(function () use ($request, $question) {
                // Update the question
                $question->update([
                    'question' => $request->question,
                    'points' => $request->points,
                ]);

                // Delete existing answers
                $question->answers()->delete();

                // Create new answers
                foreach ($request->answers as $index => $answerText) {
                    if (trim($answerText) !== '') {
                        QuizAnswer::create([
                            'question_id' => $question->id,
                            'answer' => trim($answerText),
                            'is_correct' => in_array($index, $request->correct_answers),
                            'sort_order' => $index + 1,
                        ]);
                    }
                }
            });

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Question updated successfully!']);
            }

            return redirect()->route('trainer.quiz.questions', $question->quiz_id)
                ->with('success', 'Question updated successfully!');
        } catch (\Exception $e) {
            \Log::error('Error updating question: ' . $e->getMessage());

            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Error updating question: ' . $e->getMessage()], 500);
            }

            return redirect()->back()
                ->with('error', 'Error updating question: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified question.
     */
    public function destroyQuestion(Quiz $quiz, QuizQuestion $question)
    {
        $this->authorizeQuizAccess($quiz);

        if ($question->quiz_id !== $quiz->id) {
            return redirect()->back()->with('error', 'Question does not belong to this quiz.');
        }

        try {
            $question->delete();

            return redirect()->route('trainer.quiz.questions', $quiz->id)
                ->with('success', 'Question deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error deleting question: ' . $e->getMessage());
        }
    }

    /**
     * Show quiz results and analytics.
     */
    public function results(Quiz $quiz)
    {
        $this->authorizeQuizAccess($quiz);

        $quiz->load(['course', 'lesson']);

        // Get quiz attempts with student information
        $attempts = UserQuizAttempt::with(['student'])
            ->where('quiz_id', $quiz->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Calculate detailed statistics
        $stats = [
            'total_attempts' => $quiz->attempts()->count(),
            'unique_students' => $quiz->attempts()->distinct('student_id')->count(),
            'completed_attempts' => $quiz->attempts()->whereNotNull('completed_at')->count(),
            'average_score' => round($quiz->attempts()->whereNotNull('completed_at')->avg('score') ?? 0, 2),
            'highest_score' => $quiz->attempts()->whereNotNull('completed_at')->max('score') ?? 0,
            'lowest_score' => $quiz->attempts()->whereNotNull('completed_at')->min('score') ?? 0,
            'pass_rate' => $quiz->attempts()->whereNotNull('completed_at')->count() > 0
                ? round(($quiz->attempts()->where('is_passed', true)->count() / $quiz->attempts()->whereNotNull('completed_at')->count()) * 100, 2)
                : 0,
            'average_time' => $this->calculateAverageTime($quiz),
        ];

        return view('frontend.userPanel.trainer.quiz.results', compact('quiz', 'attempts', 'stats'));
    }

    /**
     * Export quiz results to CSV.
     */
    public function exportResults(Quiz $quiz)
    {
        $this->authorizeQuizAccess($quiz);

        $attempts = UserQuizAttempt::with(['student'])
            ->where('quiz_id', $quiz->id)
            ->whereNotNull('completed_at')
            ->orderBy('created_at', 'desc')
            ->get();

        $filename = 'quiz_results_' . $quiz->id . '_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($attempts, $quiz) {
            $file = fopen('php://output', 'w');

            // Add CSV headers
            fputcsv($file, [
                'Student Name',
                'Student Email',
                'Attempt Number',
                'Score (%)',
                'Total Questions',
                'Correct Answers',
                'Status',
                'Time Taken (minutes)',
                'Started At',
                'Completed At'
            ]);

            // Add data rows
            foreach ($attempts as $attempt) {
                fputcsv($file, [
                    $attempt->student->first_name . ' ' . $attempt->student->last_name,
                    $attempt->student->email,
                    $attempt->attempt_number,
                    $attempt->score,
                    $attempt->total_questions,
                    $attempt->correct_answers,
                    $attempt->is_passed ? 'Passed' : 'Failed',
                    $attempt->time_taken_seconds ? round($attempt->time_taken_seconds / 60, 2) : 'N/A',
                    $attempt->started_at ? $attempt->started_at->format('Y-m-d H:i:s') : 'N/A',
                    $attempt->completed_at ? $attempt->completed_at->format('Y-m-d H:i:s') : 'N/A',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get lessons for a specific course (AJAX endpoint).
     */
    public function getLessons(Request $request)
    {
        $trainer = Auth::guard('trainer')->user();

        // Validate that the course belongs to the trainer
        $trainerCourseIds = CourseTrainer::where('trainer_id', $trainer->id)
            ->pluck('course_id')
            ->toArray();

        if (!in_array($request->course_id, $trainerCourseIds)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $lessons = Lesson::where('course_id', $request->course_id)
            ->where('is_active', 1)
            ->orderBy('module_number')
            ->orderBy('day_number')
            ->get(['id', 'title', 'module_number', 'day_number']);

        return response()->json($lessons);
    }

    /**
     * Toggle quiz status (active/inactive).
     */
    public function toggleStatus(Quiz $quiz)
    {
        $this->authorizeQuizAccess($quiz);

        try {
            $quiz->update(['is_active' => !$quiz->is_active]);

            $status = $quiz->is_active ? 'activated' : 'deactivated';

            return response()->json([
                'success' => true,
                'message' => "Quiz {$status} successfully!",
                'is_active' => $quiz->is_active
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating quiz status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Authorize quiz access for the current trainer.
     */
    protected function authorizeQuizAccess(Quiz $quiz)
    {
        $trainer = Auth::guard('trainer')->user();

        $trainerCourseIds = CourseTrainer::where('trainer_id', $trainer->id)
            ->pluck('course_id')
            ->toArray();

        if (!in_array($quiz->course_id, $trainerCourseIds)) {
            abort(403, 'You do not have permission to access this quiz.');
        }
    }

    /**
     * Calculate quiz statistics for trainer's courses.
     */
    protected function calculateQuizStats(array $courseIds)
    {
        $totalQuizzes = Quiz::whereIn('course_id', $courseIds)->count();
        $activeQuizzes = Quiz::whereIn('course_id', $courseIds)->where('is_active', 1)->count();
        $totalAttempts = UserQuizAttempt::whereHas('quiz', function($query) use ($courseIds) {
            $query->whereIn('course_id', $courseIds);
        })->count();
        $averageScore = UserQuizAttempt::whereHas('quiz', function($query) use ($courseIds) {
            $query->whereIn('course_id', $courseIds);
        })->whereNotNull('completed_at')->avg('score') ?? 0;

        return [
            'total_quizzes' => $totalQuizzes,
            'active_quizzes' => $activeQuizzes,
            'total_attempts' => $totalAttempts,
            'average_score' => round($averageScore, 2)
        ];
    }

    /**
     * Calculate average time taken for quiz completion.
     */
    protected function calculateAverageTime(Quiz $quiz)
    {
        $averageSeconds = $quiz->attempts()
            ->whereNotNull('completed_at')
            ->whereNotNull('time_taken_seconds')
            ->avg('time_taken_seconds');

        if (!$averageSeconds) {
            return 'N/A';
        }

        $minutes = round($averageSeconds / 60, 1);
        return $minutes . ' min';
    }
}
