<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\UserQuizAttempt;
use App\Models\QuizProgress;
use App\Services\QuizAttemptService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class QuizController extends Controller
{
    protected $quizAttemptService;

    public function __construct(QuizAttemptService $quizAttemptService)
    {
        $this->middleware('auth:student');
        $this->quizAttemptService = $quizAttemptService;
    }

    /**
     * Show quiz details and start page.
     */
    public function show(Quiz $quiz)
    {
        $student = Auth::guard('student')->user();

        // Check if student can access this quiz
        if (!$quiz->canStudentTakeQuiz($student)) {
            return redirect()->back()->with('error', 'You do not have access to this quiz or have reached the maximum number of attempts.');
        }

        // Get quiz progress for this student
        $progress = $quiz->progressForStudent($student->id);
        $attempts = $quiz->attemptsForStudent($student->id)->get();

        // Check if there's an in-progress attempt
        $inProgressAttempt = $attempts->where('completed_at', null)->first();

        return view('frontend.quiz.show', compact('quiz', 'progress', 'attempts', 'inProgressAttempt'));
    }

    /**
     * Start a new quiz attempt.
     */
    public function start(Quiz $quiz)
    {
        $student = Auth::guard('student')->user();

        // Check if student can take the quiz
        if (!$quiz->canStudentTakeQuiz($student)) {
            return redirect()->back()->with('error', 'You cannot start this quiz at this time.');
        }

        // Check if there's already an in-progress attempt
        $inProgressAttempt = $quiz->attemptsForStudent($student->id)
                                 ->whereNull('completed_at')
                                 ->first();

        if ($inProgressAttempt) {
            return redirect()->route('quiz.take', [$quiz->id, $inProgressAttempt->id]);
        }

        try {
            DB::beginTransaction();

            // Create new attempt
            $attempt = $this->quizAttemptService->startAttempt($quiz, $student);

            DB::commit();

            return redirect()->route('quiz.take', [$quiz->id, $attempt->id]);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error starting quiz: ' . $e->getMessage());
        }
    }

    /**
     * Take the quiz (show questions).
     */
    public function take(Quiz $quiz, UserQuizAttempt $attempt)
    {
        $student = Auth::guard('student')->user();

        // Verify this attempt belongs to the current student
        if ($attempt->student_id !== $student->id || $attempt->quiz_id !== $quiz->id) {
            abort(403, 'Unauthorized access to quiz attempt.');
        }

        // Check if attempt is already completed
        if ($attempt->completed_at) {
            return redirect()->route('quiz.result', [$quiz->id, $attempt->id]);
        }

        // Check if time limit has expired
        if ($quiz->time_limit_minutes && $attempt->started_at) {
            $timeLimit = $attempt->started_at->addMinutes($quiz->time_limit_minutes);
            if (now()->gt($timeLimit)) {
                // Auto-submit the quiz
                return $this->autoSubmit($quiz, $attempt);
            }
        }

        // Get questions with answers (randomized if needed)
        $questions = $this->quizAttemptService->getQuestionsForAttempt($quiz, $attempt);

        // Calculate remaining time
        $remainingTime = null;
        if ($quiz->time_limit_minutes && $attempt->started_at) {
            $endTime = $attempt->started_at->addMinutes($quiz->time_limit_minutes);
            $remainingTime = now()->diffInSeconds($endTime, false);
            if ($remainingTime <= 0) {
                return $this->autoSubmit($quiz, $attempt);
            }
        }

        return view('frontend.quiz.take', compact('quiz', 'attempt', 'questions', 'remainingTime'));
    }

    /**
     * Submit quiz answers.
     */
    public function submit(Request $request, Quiz $quiz, UserQuizAttempt $attempt)
    {
        $student = Auth::guard('student')->user();

        // Verify this attempt belongs to the current student
        if ($attempt->student_id !== $student->id || $attempt->quiz_id !== $quiz->id) {
            abort(403, 'Unauthorized access to quiz attempt.');
        }

        // Check if attempt is already completed
        if ($attempt->completed_at) {
            return redirect()->route('quiz.result', [$quiz->id, $attempt->id]);
        }

        try {
            DB::beginTransaction();

            // Process the submission
            $this->quizAttemptService->submitAttempt($attempt, $request->input('answers', []));

            DB::commit();

            return redirect()->route('quiz.result', [$quiz->id, $attempt->id])
                           ->with('success', 'Quiz submitted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Error submitting quiz: ' . $e->getMessage());
        }
    }

    /**
     * Show quiz results.
     */
    public function result(Quiz $quiz, UserQuizAttempt $attempt)
    {
        $student = Auth::guard('student')->user();

        // Verify this attempt belongs to the current student
        if ($attempt->student_id !== $student->id || $attempt->quiz_id !== $quiz->id) {
            abort(403, 'Unauthorized access to quiz attempt.');
        }

        // Check if attempt is completed
        if (!$attempt->completed_at) {
            return redirect()->route('quiz.take', [$quiz->id, $attempt->id]);
        }

        // Get detailed results if quiz allows showing results immediately
        $detailedResults = null;
        if ($quiz->show_results_immediately) {
            $detailedResults = $attempt->getDetailedResults();
        }

        // Get progress information
        $progress = $quiz->progressForStudent($student->id);

        return view('frontend.quiz.result', compact('quiz', 'attempt', 'detailedResults', 'progress'));
    }

    /**
     * Auto-submit quiz when time expires.
     */
    protected function autoSubmit(Quiz $quiz, UserQuizAttempt $attempt)
    {
        try {
            DB::beginTransaction();

            // Submit with current answers (may be empty)
            $this->quizAttemptService->submitAttempt($attempt, []);

            DB::commit();

            return redirect()->route('quiz.result', [$quiz->id, $attempt->id])
                           ->with('warning', 'Quiz was automatically submitted due to time limit expiration.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('quiz.show', $quiz->id)
                           ->with('error', 'Error auto-submitting quiz: ' . $e->getMessage());
        }
    }

    /**
     * Save quiz progress (AJAX endpoint for auto-save).
     */
    public function saveProgress(Request $request, Quiz $quiz, UserQuizAttempt $attempt)
    {
        $student = Auth::guard('student')->user();

        // Verify this attempt belongs to the current student
        if ($attempt->student_id !== $student->id || $attempt->quiz_id !== $quiz->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Check if attempt is already completed
        if ($attempt->completed_at) {
            return response()->json(['error' => 'Quiz already completed'], 400);
        }

        try {
            // Save current answers without submitting
            $answers = $request->input('answers', []);
            $attempt->answers = $answers;
            $attempt->save();

            return response()->json(['success' => true, 'message' => 'Progress saved']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error saving progress'], 500);
        }
    }

    /**
     * Get remaining time for quiz (AJAX endpoint).
     */
    public function getRemainingTime(Quiz $quiz, UserQuizAttempt $attempt)
    {
        $student = Auth::guard('student')->user();

        // Verify this attempt belongs to the current student
        if ($attempt->student_id !== $student->id || $attempt->quiz_id !== $quiz->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if (!$quiz->time_limit_minutes || !$attempt->started_at) {
            return response()->json(['unlimited' => true]);
        }

        $endTime = $attempt->started_at->addMinutes($quiz->time_limit_minutes);
        $remainingSeconds = now()->diffInSeconds($endTime, false);

        if ($remainingSeconds <= 0) {
            return response()->json(['expired' => true]);
        }

        return response()->json([
            'remaining_seconds' => $remainingSeconds,
            'formatted_time' => $this->formatTime($remainingSeconds)
        ]);
    }

    /**
     * Format time in MM:SS format.
     */
    protected function formatTime($seconds)
    {
        $minutes = floor($seconds / 60);
        $seconds = $seconds % 60;
        return sprintf('%02d:%02d', $minutes, $seconds);
    }
}
