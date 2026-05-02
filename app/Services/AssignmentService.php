<?php

namespace App\Services;

use App\Models\Assignment;
use App\Models\AssignmentAnswer;
use App\Models\AssignmentFeedback;
use App\Models\StudentCourses;
use App\Models\Quiz;
use App\Models\QuizProgress;
use App\Models\UserQuizAttempt;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AssignmentService
{
    public function getAssignments()
    {
        $enrolledCourse = StudentCourses::where('student_id', Auth()->guard('student')->id())->pluck('course_id');
        return Assignment::whereIn('course_id', $enrolledCourse)
            ->where('is_active', true)
            ->with(['course', 'answer' => function($query) {
                $query->where('student_id', Auth::guard('student')->id());
            }])
            ->latest()
            ->get();
    }

    public function getAssignment($assignmentId)
    {
        $studentId = Auth::guard('student')->id();
        $enrolledCourses = StudentCourses::where('student_id', $studentId)->pluck('course_id');

        return Assignment::whereIn('course_id', $enrolledCourses)
            ->where('id', $assignmentId)
            ->where('is_active', true)
            ->with(['course'])
            ->firstOrFail();
    }

    public function getAssignmentsWithDetails()
    {
        $studentId = Auth::guard('student')->id();
        $enrolledCourses = StudentCourses::where('student_id', $studentId)->pluck('course_id');

        $assignments = Assignment::whereIn('course_id', $enrolledCourses)
            ->where('is_active', true)
            ->with(['course'])
            ->latest()
            ->get();

        return $assignments->map(function ($assignment) use ($studentId) {
            $submission = AssignmentAnswer::where('assignment_id', $assignment->id)
                ->where('student_id', $studentId)
                ->first();

            // Get grade feedback (not discussion messages)
            $feedback = AssignmentFeedback::where('assignment_id', $assignment->id)
                ->where('student_id', $studentId)
                ->where('message_type', 'grade')
                ->whereNotNull('mark')
                ->first();

            $assignment->submission = $submission;
            $assignment->feedback = $feedback;
            $assignment->is_submitted = !is_null($submission);
            $assignment->is_graded = !is_null($feedback) && !is_null($feedback->mark);
            $assignment->is_overdue = $assignment->deadline && Carbon::parse($assignment->deadline)->isPast();
            $assignment->days_until_due = $assignment->deadline ? Carbon::now()->diffInDays(Carbon::parse($assignment->deadline), false) : null;

            return $assignment;
        });
    }



    public function getAnswear($assignmentId)
    {
        return AssignmentAnswer::where('assignment_id', $assignmentId)
            ->where('student_id', Auth::guard('student')->id())
            ->get();
    }

    public function getFeedbacks($assignmentId)
    {
        return AssignmentFeedback::where('assignment_id', $assignmentId)->paginate(15);
    }

    public function getGradeFeedback($assignmentId)
    {
        return AssignmentFeedback::where('assignment_id', $assignmentId)
            ->where('student_id', Auth::guard('student')->id())
            ->where('message_type', 'grade')
            ->whereNotNull('mark')
            ->first();
    }

    public function checkExistingSubmission($assignmentId)
    {
        return AssignmentAnswer::where('assignment_id', $assignmentId)
            ->where('student_id', Auth::guard('student')->id())
            ->exists();
    }

    public function submitAnswear($request, $assignmentId)
    {
        $imageUrl = null;
        if ($request->hasFile('answer')) {
            $answearFile = $request->file('answer');
            $answearName = time() . '.' . $answearFile->extension();
            $answearFile->move(public_path('images/assignment/submits/'), $answearName);
            $imageUrl = url('images/assignment/submits/' . $answearName);
        }

        AssignmentAnswer::create([
            'assignment_id' => $assignmentId,
            'student_id' => Auth::guard('student')->id(),
            'answer' => $imageUrl,
        ]);
    }

    public function unsubmitAnswear($assignmentId)
    {
        AssignmentAnswer::where('assignment_id', $assignmentId)
            ->where('student_id', Auth::guard('student')->id())
            ->delete();
    }

    public function storeFeedback($request, $assignmentId)
    {
        AssignmentFeedback::create([
            'assignment_id' => $assignmentId,
            'student_id' => Auth::guard('student')->id(),
            'feedback' => $request->feedback,
            'message_type' => 'discussion',
            'sender_type' => 'student',
        ]);
    }

    public function sendDiscussionMessage($request, $assignmentId)
    {
        $studentId = Auth::guard('student')->id();

        if (!$studentId) {
            throw new \Exception('Student not authenticated');
        }

        $message = AssignmentFeedback::create([
            'assignment_id' => $assignmentId,
            'student_id' => $studentId,
            'feedback' => $request->feedback,
            'message_type' => 'discussion',
            'sender_type' => 'student',
        ]);

        // Load relationships for broadcasting
        $message->load(['student', 'assignment']);

        // Try to broadcast the message (don't fail if broadcasting fails)
        try {
            broadcast(new \App\Events\AssignmentMessageSent($message));
        } catch (\Exception $e) {
            \Log::warning('Failed to broadcast message: ' . $e->getMessage());
        }

        return $message;
    }

    public function getDiscussionMessages($assignmentId, $request = null)
    {
        $studentId = Auth::guard('student')->id();

        if (!$studentId) {
            throw new \Exception('Student not authenticated');
        }

        // Get messages for this assignment and student
        $query = AssignmentFeedback::where('assignment_id', $assignmentId)
            ->where('student_id', $studentId)
            ->where('message_type', 'discussion')
            ->with(['student', 'trainer']);

        // If last_id is provided, get only newer messages (for polling)
        if ($request && $request->has('last_id') && $request->last_id > 0) {
            $query->where('id', '>', $request->last_id);
        }

        return $query->orderBy('created_at', 'asc')->get();
    }

    public function getQuizzesWithDetails()
    {
        $studentId = Auth::guard('student')->id();
        $enrolledCourses = StudentCourses::where('student_id', $studentId)->pluck('course_id');

        $quizzes = Quiz::whereIn('course_id', $enrolledCourses)
            ->where('is_active', true)
            ->with(['course', 'questions'])
            ->latest()
            ->get();

        return $quizzes->map(function ($quiz) use ($studentId) {
            $progress = QuizProgress::where('quiz_id', $quiz->id)
                ->where('student_id', $studentId)
                ->first();

            $attempts = UserQuizAttempt::where('quiz_id', $quiz->id)
                ->where('student_id', $studentId)
                ->orderBy('attempt_number')
                ->get();

            $quiz->progress = $progress;
            $quiz->attempts = $attempts;
            $quiz->is_completed = $progress ? $progress->is_completed : false;
            $quiz->is_passed = $progress ? $progress->is_passed : false;
            $quiz->best_score = $progress ? $progress->best_score : 0;
            $quiz->attempts_count = $attempts->count();

            // Fix can_attempt logic - allow attempts if not passed and under max attempts
            $maxAttempts = $quiz->max_attempts ?? 999; // Default to unlimited if not set
            $quiz->can_attempt = !$quiz->is_passed && ($quiz->attempts_count < $maxAttempts);
            $quiz->remaining_attempts = $maxAttempts - $quiz->attempts_count;

            return $quiz;
        });
    }

    public function getAssignmentStatistics()
    {
        $studentId = Auth::guard('student')->id();
        $enrolledCourses = StudentCourses::where('student_id', $studentId)->pluck('course_id');

        $assignments = Assignment::whereIn('course_id', $enrolledCourses)
            ->where('is_active', true)
            ->get();

        $totalAssignments = $assignments->count();

        $submittedAssignments = AssignmentAnswer::whereIn('assignment_id', $assignments->pluck('id'))
            ->where('student_id', $studentId)
            ->count();

        $gradedAssignments = AssignmentFeedback::whereIn('assignment_id', $assignments->pluck('id'))
            ->where('student_id', $studentId)
            ->where('message_type', 'grade')
            ->whereNotNull('mark')
            ->count();

        $overdueAssignments = $assignments->filter(function ($assignment) {
            return $assignment->deadline && Carbon::parse($assignment->deadline)->isPast();
        })->count();

        $averageScore = AssignmentFeedback::whereIn('assignment_id', $assignments->pluck('id'))
            ->where('student_id', $studentId)
            ->where('message_type', 'grade')
            ->whereNotNull('mark')
            ->avg('mark') ?? 0;

        return [
            'total_assignments' => $totalAssignments,
            'submitted_assignments' => $submittedAssignments,
            'graded_assignments' => $gradedAssignments,
            'pending_assignments' => $totalAssignments - $submittedAssignments,
            'overdue_assignments' => $overdueAssignments,
            'average_score' => round($averageScore, 1),
        ];
    }

    public function getQuizStatistics()
    {
        $studentId = Auth::guard('student')->id();
        $enrolledCourses = StudentCourses::where('student_id', $studentId)->pluck('course_id');

        $quizzes = Quiz::whereIn('course_id', $enrolledCourses)
            ->where('is_active', true)
            ->get();

        $totalQuizzes = $quizzes->count();

        $completedQuizzes = QuizProgress::whereIn('quiz_id', $quizzes->pluck('id'))
            ->where('student_id', $studentId)
            ->where('is_completed', true)
            ->count();

        $passedQuizzes = QuizProgress::whereIn('quiz_id', $quizzes->pluck('id'))
            ->where('student_id', $studentId)
            ->where('is_passed', true)
            ->count();

        $averageScore = QuizProgress::whereIn('quiz_id', $quizzes->pluck('id'))
            ->where('student_id', $studentId)
            ->avg('best_score') ?? 0;

        return [
            'total_quizzes' => $totalQuizzes,
            'completed_quizzes' => $completedQuizzes,
            'passed_quizzes' => $passedQuizzes,
            'pending_quizzes' => $totalQuizzes - $completedQuizzes,
            'average_score' => round($averageScore, 1),
        ];
    }
}
