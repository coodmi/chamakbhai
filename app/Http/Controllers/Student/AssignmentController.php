<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\AnswearStoreRequest;
use App\Http\Requests\FeedbackStoreRequest;
use App\Models\AssignmentFeedback;
use App\Services\AssignmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssignmentController extends Controller
{
    protected $assignmentService;

    public function __construct(AssignmentService $assignmentService)
    {
        $this->assignmentService = $assignmentService;
    }

    public function index()
    {
        $assignments = $this->assignmentService->getAssignmentsWithDetails();
        $quizzes = $this->assignmentService->getQuizzesWithDetails();
        $assignmentStats = $this->assignmentService->getAssignmentStatistics();
        $quizStats = $this->assignmentService->getQuizStatistics();

        // Combine assignments and quizzes for unified display
        $allItems = collect();

        // Add assignments
        foreach ($assignments as $assignment) {
            $allItems->push([
                'type' => 'assignment',
                'id' => $assignment->id,
                'title' => $assignment->title ?? 'Untitled Assignment',
                'description' => $assignment->description,
                'content' => $assignment->content,
                'course' => $assignment->course,
                'course_name' => $assignment->course ? $assignment->course->title : 'No Course',
                'deadline' => $assignment->deadline,
                'mark' => $assignment->mark,
                'is_submitted' => $assignment->is_submitted,
                'is_graded' => $assignment->is_graded,
                'is_overdue' => $assignment->is_overdue,
                'days_until_due' => $assignment->days_until_due,
                'submission' => $assignment->submission,
                'feedback' => $assignment->feedback,
                'file' => $assignment->file,
                'file_1' => $assignment->file_1,
                'file_2' => $assignment->file_2,
                'created_at' => $assignment->created_at,
            ]);
        }

        // Add quizzes
        foreach ($quizzes as $quiz) {
            $allItems->push([
                'type' => 'quiz',
                'id' => $quiz->id,
                'title' => $quiz->title,
                'description' => $quiz->description,
                'course' => $quiz->course,
                'course_name' => $quiz->course ? $quiz->course->title : 'No Course',
                'time_limit_minutes' => $quiz->time_limit_minutes,
                'max_attempts' => $quiz->max_attempts,
                'passing_score' => $quiz->passing_score,
                'questions_count' => $quiz->questions->count(),
                'is_completed' => $quiz->is_completed,
                'is_passed' => $quiz->is_passed,
                'best_score' => $quiz->best_score,
                'attempts_count' => $quiz->attempts_count,
                'can_attempt' => $quiz->can_attempt,
                'remaining_attempts' => $quiz->remaining_attempts,
                'progress' => $quiz->progress,
                'attempts' => $quiz->attempts,
                'created_at' => $quiz->created_at,
            ]);
        }

        // Sort by creation date (newest first)
        $allItems = $allItems->sortByDesc('created_at');

        return view('frontend.userPanel.student.assignment', compact(
            'assignments',
            'quizzes',
            'allItems',
            'assignmentStats',
            'quizStats'
        ));
    }

    public function show($id)
    {
        $assignment = $this->assignmentService->getAssignment($id);
        $answer = $this->assignmentService->getAnswear($assignment->id);
        $feedbacks = $this->assignmentService->getFeedbacks($assignment->id);
        $gradeFeedback = $this->assignmentService->getGradeFeedback($assignment->id);

        return view('frontend.userPanel.student.assignment.show', compact('assignment', 'feedbacks', 'answer', 'gradeFeedback'));
    }

    public function submit(AnswearStoreRequest $request, $id)
    {
        $existingSubmission = $this->assignmentService->checkExistingSubmission($id);

        if ($existingSubmission) {
            return redirect()->back()->with('submit', 'You have already submitted.');
        }else{
            $this->assignmentService->submitAnswear($request, $id);
            return redirect()->back()->with('submit', 'Successfully submitted.');
        }
    }

    public function unsubmit($id)
    {
        $this->assignmentService->unsubmitAnswear($id);
        return redirect()->back()->with('unsubmit', 'Successfully unsubmitted.');
    }

    public function feedbackStore(FeedbackStoreRequest $request, $id)
    {
        $this->assignmentService->storeFeedback($request, $id);
        return redirect()->back()->with('feedback', 'Successfully commented.');
    }

    public function sendMessage(Request $request, $id)
    {
        try {
            // Simple validation
            if (!$request->has('feedback') || empty(trim($request->feedback))) {
                return response()->json([
                    'success' => false,
                    'message' => 'Message content is required'
                ], 422);
            }

            // Check authentication
            $studentId = Auth::guard('student')->id();
            if (!$studentId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Student not authenticated'
                ], 401);
            }

            // Create message directly without service layer for now
            $message = AssignmentFeedback::create([
                'assignment_id' => $id,
                'student_id' => $studentId,
                'feedback' => trim($request->feedback),
                'message_type' => 'discussion',
                'sender_type' => 'student',
                'is_read' => false
            ]);

            // Load student relationship
            $message->load('student');

            return response()->json([
                'success' => true,
                'message' => 'Message sent successfully',
                'data' => [
                    'id' => $message->id,
                    'message' => $message->feedback,
                    'sender_name' => $message->student->name ?? 'Student',
                    'sender_avatar' => $message->student->avatar ?? asset('frontend/assets/images/default-avatar.png'),
                    'sender_type' => $message->sender_type,
                    'created_at' => $message->created_at->toISOString(),
                    'formatted_time' => $message->created_at->format('M j, Y g:i A'),
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('SendMessage error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to send message: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getMessages(Request $request, $id)
    {
        try {
            $messages = $this->assignmentService->getDiscussionMessages($id, $request);

            return response()->json([
                'success' => true,
                'messages' => $messages->map(function ($message) {
                    return [
                        'id' => $message->id,
                        'message' => $message->feedback,
                        'sender_name' => $message->sender_name,
                        'sender_avatar' => $message->sender_avatar,
                        'sender_type' => $message->sender_type,
                        'student_id' => $message->student_id,
                        'trainer_id' => $message->trainer_id,
                        'created_at' => $message->created_at->toISOString(),
                        'formatted_time' => $message->created_at->format('M j, Y g:i A'),
                    ];
                })
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to get discussion messages: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load messages: ' . $e->getMessage()
            ], 500);
        }
    }

    public function downloadFile($assignmentId, $fileType = 'file')
    {
        try {
            $assignment = $this->assignmentService->getAssignment($assignmentId);

            $fileUrl = null;
            switch ($fileType) {
                case 'file':
                    $fileUrl = $assignment->file;
                    break;
                case 'file_1':
                    $fileUrl = $assignment->file_1;
                    break;
                case 'file_2':
                    $fileUrl = $assignment->file_2;
                    break;
            }

            if (!$fileUrl) {
                return redirect()->back()->with('error', 'No file attached for this assignment.');
            }

            // If it's a full URL, redirect to it
            if (filter_var($fileUrl, FILTER_VALIDATE_URL)) {
                return redirect($fileUrl);
            }

            // Handle relative paths - try to find the file
            $filePath = ltrim($fileUrl, '/');

            // Try different possible locations
            $possiblePaths = [
                public_path($filePath),
                public_path('uploads/' . $filePath),
                public_path('storage/' . $filePath),
                public_path('files/' . $filePath),
                storage_path('app/public/' . $filePath),
                storage_path('app/uploads/' . $filePath),
            ];

            foreach ($possiblePaths as $fullPath) {
                if (file_exists($fullPath) && is_file($fullPath)) {
                    $originalName = basename($fullPath);

                    // Set appropriate headers
                    $headers = [
                        'Content-Type' => mime_content_type($fullPath),
                        'Content-Disposition' => 'attachment; filename="' . $originalName . '"',
                    ];

                    return response()->download($fullPath, $originalName, $headers);
                }
            }

            // If file still not found, try to serve it as a URL
            $fullUrl = url($fileUrl);
            if (@get_headers($fullUrl)) {
                return redirect($fullUrl);
            }

            // Return error with debug information
            return redirect()->back()->with('error', 'File not found. Please contact your instructor. (Path: ' . $fileUrl . ')');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error downloading file: ' . $e->getMessage());
        }
    }
}
