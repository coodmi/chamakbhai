<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Http\Requests\TrainerAssignmentStoreRequest;
use App\Http\Requests\TrainerAssignmentUpdateRequest;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\AssignmentAnswer;
use App\Models\AssignmentFeedback;
use App\Models\Student;
use App\Models\Trainer;
use App\Models\CourseTrainer;
use App\Services\TrainerAssignmentService;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        $trainerId = Auth::guard('trainer')->user()->id;

        // Get trainer's courses through CourseTrainer relationship
        $courseIds = CourseTrainer::where('trainer_id', $trainerId)->pluck('course_id');
        $courses = Course::whereIn('id', $courseIds)->get();

        $assignmentsQuery = Assignment::whereIn('course_id', $courseIds);

        if ($request->has('course_id') && $request->course_id != '') {
            $assignmentsQuery->where('course_id', $request->course_id);
        }

        $assignments = $assignmentsQuery->paginate(10);

        $trainer = Trainer::find($trainerId);

        return view('frontend.userPanel.trainer.assignment.index', compact('assignments', 'courses', 'trainer'));
    }

    public function create(){
        $trainerId = Auth::guard('trainer')->user()->id;
        $trainer = Trainer::find($trainerId);

        // Get trainer's courses through CourseTrainer relationship
        $courseIds = CourseTrainer::where('trainer_id', $trainerId)->pluck('course_id');
        $courses = Course::whereIn('id', $courseIds)->get();

        return view('frontend.userPanel.trainer.assignment.create', compact('trainer','courses'));
    }

    public function store(TrainerAssignmentStoreRequest $request, TrainerAssignmentService $trainerAssignmentService)
    {
        try{
            $data = $request->all();
            $trainerAssignmentService->store($data, $request);
            $this->setSuccessMessage('Assignment has been created');
            return redirect()->route('trainer.assignment.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function edit(Assignment $assignment)
    {
        $trainerId = Auth::guard('trainer')->user()->id;
        $trainer = Trainer::find($trainerId);

        // Verify trainer owns this assignment's course
        $courseTrainer = CourseTrainer::where('trainer_id', $trainerId)
            ->where('course_id', $assignment->course_id)
            ->first();

        if (!$courseTrainer) {
            return redirect()->route('trainer.assignment.index')
                ->with('error', 'You do not have permission to edit this assignment.');
        }

        // Get trainer's courses through CourseTrainer relationship
        $courseIds = CourseTrainer::where('trainer_id', $trainerId)->pluck('course_id');
        $courses = Course::whereIn('id', $courseIds)->get();

        return view('frontend.userPanel.trainer.assignment.edit', compact('assignment','trainer','courses'));
    }

    public function update(TrainerAssignmentUpdateRequest $request, TrainerAssignmentService $trainerAssignmentService, Assignment $assignment)
    {
        try{
            $data = $request->all();
            $trainerAssignmentService->update($assignment, $data);
            $this->setSuccessMessage('Assignments has been updated');
            return redirect()->route('trainer.assignment.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function destroy(TrainerAssignmentService $trainerAssignmentService, Assignment $assignment)
    {
        try{
            $assignment = $trainerAssignmentService->destroy($assignment);
            $this->setSuccessMessage('Assignment has been deleted');
            return redirect()->route('trainer.assignment.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function answerIndex(Request $request)
    {
        $trainerId = Auth::guard('trainer')->user()->id;

        // Get trainer's courses through CourseTrainer relationship
        $courseIds = CourseTrainer::where('trainer_id', $trainerId)->pluck('course_id');
        $courses = Course::whereIn('id', $courseIds)->get();

        $answersQuery = AssignmentAnswer::with(['assignment.course', 'student'])
            ->whereHas('assignment', function ($query) use ($courseIds) {
                $query->whereIn('course_id', $courseIds);
            });

        if ($request->has('course_id') && $request->course_id != '') {
            $answersQuery->whereHas('assignment', function ($query) use ($request) {
                $query->where('course_id', $request->course_id);
            });
        }

        $answers = $answersQuery->paginate(10);

        $feedbacks = [];
        foreach ($answers as $answer) {
            $feedbacks[$answer->id] = AssignmentFeedback::where('student_id', $answer->student_id)
                ->where('assignment_id', $answer->assignment_id)
                ->first();
        }

        $trainer = Trainer::find($trainerId);

        return view('frontend.userPanel.trainer.assignment.answer.index', compact('answers', 'trainer', 'feedbacks', 'courses'));
    }

    public function answerView(AssignmentAnswer $answer)
    {
        $trainerId = Auth::guard('trainer')->user()->id;
        $trainer = Trainer::find($trainerId);

        // Verify trainer owns this assignment's course
        $courseTrainer = CourseTrainer::where('trainer_id', $trainerId)
            ->where('course_id', $answer->assignment->course_id)
            ->first();

        if (!$courseTrainer) {
            return redirect()->route('trainer.assignment.answer.index')
                ->with('error', 'You do not have permission to view this assignment answer.');
        }

        $answer = AssignmentAnswer::with(['assignment.course', 'student'])
            ->findOrFail($answer->id);

        $feedback = AssignmentFeedback::where('assignment_id', $answer->assignment_id)
            ->where('student_id', $answer->student_id)
            ->first();

        return view('frontend.userPanel.trainer.assignment.answer.view', compact('answer', 'trainer', 'feedback'));
    }

    public function answerFeedback(Request $request)
    {
        $feedback = new AssignmentFeedback();
        $feedback->assignment_id = $request->assignment_id;
        $feedback->student_id = $request->student_id;
        $feedback->mark = $request->mark;
        $feedback->feedback = $request->feedback;
        $feedback->save();

        return redirect()->route('trainer.assignment.answer.index')->with('success','Feedback saved successfully');
    }

    public function marks(Request $request)
    {
        $trainerId = Auth::guard('trainer')->user()->id;

        // Get trainer's courses through CourseTrainer relationship
        $courseIds = CourseTrainer::where('trainer_id', $trainerId)->pluck('course_id');
        $assignments = Assignment::whereIn('course_id', $courseIds)->pluck('id');

        $feedbacksQuery = AssignmentFeedback::whereIn('assignment_id', $assignments);

        if ($request->has('assignment_content') && $request->assignment_content != '') {
            $feedbacksQuery->whereHas('assignment', function ($query) use ($request) {
                $query->where('content', 'like', '%' . $request->assignment_content . '%');
            });
        }

        $feedbacks = $feedbacksQuery->paginate(10);
        $trainer = Trainer::find($trainerId);

        $assignmentContents = Assignment::whereIn('course_id', $courseIds)->distinct()->pluck('content');

        return view('frontend.userPanel.trainer.assignment.marks-index', compact('feedbacks', 'trainer', 'assignmentContents'));
    }

    public function discussions(Request $request)
    {
        $trainerId = Auth::guard('trainer')->user()->id;

        // Get trainer's courses through CourseTrainer relationship
        $courseIds = CourseTrainer::where('trainer_id', $trainerId)->pluck('course_id');
        $assignments = Assignment::whereIn('course_id', $courseIds)->get();

        // Get assignments with discussion activity
        $assignmentsWithDiscussions = Assignment::whereIn('course_id', $courseIds)
            ->withCount(['feedback as discussion_count' => function ($query) {
                $query->where('message_type', 'discussion');
            }])
            ->withCount(['feedback as unread_count' => function ($query) {
                $query->where('message_type', 'discussion')
                      ->where('is_read', false)
                      ->where('sender_type', 'student');
            }])
            ->having('discussion_count', '>', 0)
            ->with(['course'])
            ->paginate(10);

        $trainer = Trainer::find($trainerId);

        return view('frontend.userPanel.trainer.assignment.discussions', compact('assignmentsWithDiscussions', 'trainer'));
    }

    public function discussionDetail($assignmentId)
    {
        $trainerId = Auth::guard('trainer')->user()->id;

        // Verify trainer has access to this assignment
        $courseIds = CourseTrainer::where('trainer_id', $trainerId)->pluck('course_id');
        $assignment = Assignment::whereIn('course_id', $courseIds)
            ->where('id', $assignmentId)
            ->with(['course'])
            ->firstOrFail();

        // Get students enrolled in this assignment's course with their discussion messages
        $students = Student::whereHas('studentCourses', function ($query) use ($assignment) {
            $query->where('course_id', $assignment->course_id);
        })->with(['assignmentFeedbacks' => function ($query) use ($assignmentId) {
            $query->where('assignment_id', $assignmentId)
                  ->where('message_type', 'discussion')
                  ->orderBy('created_at', 'desc');
        }])
        ->get()
        ->sortByDesc(function ($student) use ($assignmentId) {
            // Get the latest message timestamp for this student in this assignment
            $latestMessage = $student->assignmentFeedbacks
                ->where('assignment_id', $assignmentId)
                ->where('message_type', 'discussion')
                ->first();

            return $latestMessage ? $latestMessage->created_at : '1970-01-01 00:00:00';
        })
        ->values(); // Reset array keys

        // Get all discussion messages for this assignment
        $messages = AssignmentFeedback::where('assignment_id', $assignmentId)
            ->where('message_type', 'discussion')
            ->with(['student', 'trainer'])
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark trainer's unread messages as read
        AssignmentFeedback::where('assignment_id', $assignmentId)
            ->where('message_type', 'discussion')
            ->where('sender_type', 'student')
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        $trainer = Trainer::find($trainerId);

        return view('frontend.userPanel.trainer.assignment.discussion-detail', compact('assignment', 'students', 'messages', 'trainer'));
    }

    public function sendDiscussionMessage(Request $request, $assignmentId)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'student_id' => 'required|exists:students,id'
        ]);

        $trainerId = Auth::guard('trainer')->user()->id;

        // Verify trainer has access to this assignment
        $courseIds = CourseTrainer::where('trainer_id', $trainerId)->pluck('course_id');
        $assignment = Assignment::whereIn('course_id', $courseIds)
            ->where('id', $assignmentId)
            ->firstOrFail();

        try {
            $message = AssignmentFeedback::create([
                'assignment_id' => $assignmentId,
                'student_id' => $request->student_id,
                'trainer_id' => $trainerId,
                'feedback' => $request->message,
                'message_type' => 'discussion',
                'sender_type' => 'trainer',
            ]);

            // Load relationships for broadcasting
            $message->load(['student', 'trainer', 'assignment']);

            // Broadcast the message
            broadcast(new \App\Events\AssignmentMessageSent($message));

            return response()->json([
                'success' => true,
                'message' => 'Message sent successfully',
                'data' => [
                    'id' => $message->id,
                    'message' => $message->feedback,
                    'sender_name' => $message->sender_name,
                    'sender_avatar' => $message->sender_avatar,
                    'sender_type' => $message->sender_type,
                    'created_at' => $message->created_at->toISOString(),
                    'formatted_time' => $message->created_at->format('M j, Y g:i A'),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send message. Please try again.'
            ], 500);
        }
    }

    public function getDiscussionMessages(Request $request, $assignmentId)
    {
        $trainerId = Auth::guard('trainer')->user()->id;

        // Verify trainer has access to this assignment
        $courseIds = CourseTrainer::where('trainer_id', $trainerId)->pluck('course_id');
        $assignment = Assignment::whereIn('course_id', $courseIds)
            ->where('id', $assignmentId)
            ->firstOrFail();

        try {
            $query = AssignmentFeedback::where('assignment_id', $assignmentId)
                ->where('message_type', 'discussion')
                ->with(['student', 'trainer']);

            // If last_id is provided, get only newer messages (for polling)
            if ($request->has('last_id') && $request->last_id > 0) {
                $query->where('id', '>', $request->last_id);
            }

            // If student_id is provided, filter messages for that student
            if ($request->has('student_id') && $request->student_id) {
                $query->where('student_id', $request->student_id);
            }

            $messages = $query->orderBy('created_at', 'asc')->get();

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
            return response()->json([
                'success' => false,
                'message' => 'Failed to load messages. Please try again.'
            ], 500);
        }
    }

    public function getUnreadCounts($assignmentId)
    {
        $trainerId = Auth::guard('trainer')->user()->id;

        // Verify trainer has access to this assignment
        $courseIds = CourseTrainer::where('trainer_id', $trainerId)->pluck('course_id');
        $assignment = Assignment::whereIn('course_id', $courseIds)
            ->where('id', $assignmentId)
            ->firstOrFail();

        try {
            // Get students enrolled in this assignment's course
            $students = Student::whereHas('studentCourses', function ($query) use ($assignment) {
                $query->where('course_id', $assignment->course_id);
            })->get();

            $unreadCounts = [];

            foreach ($students as $student) {
                $unreadCount = AssignmentFeedback::where('assignment_id', $assignmentId)
                    ->where('message_type', 'discussion')
                    ->where('sender_type', 'student')
                    ->where('student_id', $student->id)
                    ->where('is_read', false)
                    ->count();

                $unreadCounts[$student->id] = $unreadCount;
            }

            return response()->json([
                'success' => true,
                'unread_counts' => $unreadCounts
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load unread counts. Please try again.'
            ], 500);
        }
    }

    public function submissions(Request $request, Assignment $assignment)
    {
        $trainerId = Auth::guard('trainer')->user()->id;

        // Verify trainer has access to this assignment
        $courseIds = CourseTrainer::where('trainer_id', $trainerId)->pluck('course_id');
        if (!$courseIds->contains($assignment->course_id)) {
            abort(403, 'Unauthorized access to this assignment.');
        }

        // Get all students enrolled in this assignment's course
        $students = Student::whereHas('studentCourses', function ($query) use ($assignment) {
            $query->where('course_id', $assignment->course_id);
        })->with(['assignmentAnswers' => function ($query) use ($assignment) {
            $query->where('assignment_id', $assignment->id);
        }])->whereNotNull('id')->get();

        // Get grades for this assignment
        $grades = AssignmentFeedback::where('assignment_id', $assignment->id)
            ->where('message_type', 'grade')
            ->whereNotNull('mark')
            ->get()
            ->keyBy('student_id');

        $trainer = Trainer::find($trainerId);

        return view('frontend.userPanel.trainer.assignment.submissions', compact(
            'assignment',
            'students',
            'grades',
            'trainer'
        ));
    }

    public function gradeSubmission(Request $request, Assignment $assignment, $studentId)
    {
        $trainerId = Auth::guard('trainer')->user()->id;

        // Manual student resolution since route model binding is failing
        $student = Student::find($studentId);

        // Verify assignment and student exist
        if (!$assignment) {
            return redirect()->route('trainer.assignment.index')->with('error', 'Assignment not found.');
        }

        if (!$student) {
            return redirect()->route('trainer.assignment.submissions', $assignment->id)->with('error', 'Student not found.');
        }

        // Verify trainer has access to this assignment
        $courseIds = CourseTrainer::where('trainer_id', $trainerId)->pluck('course_id');
        if (!$courseIds->contains($assignment->course_id)) {
            abort(403, 'Unauthorized access to this assignment.');
        }

        $isEnrolled = $student->studentCourses()->where('course_id', $assignment->course_id)->exists();
        if (!$isEnrolled) {
            return redirect()->back()->with('error', 'Student is not enrolled in this course.');
        }

        // Get student's submission with student relationship
        $submission = AssignmentAnswer::where('assignment_id', $assignment->id)
            ->where('student_id', $student->id)
            ->with('student')
            ->first();

        if (!$submission) {
            return redirect()->back()->with('error', 'No submission found for this student.');
        }

        // Always use the student from the submission relationship since route model binding is failing
        if ($submission->student) {
            $student = $submission->student;
        } else {
            // Fallback to manual resolution
            $student = Student::find($studentId);
        }

        // Get existing grade if any
        $existingGrade = AssignmentFeedback::where('assignment_id', $assignment->id)
            ->where('student_id', $student->id)
            ->where('message_type', 'grade')
            ->first();

        $trainer = Trainer::find($trainerId);

        return view('frontend.userPanel.trainer.assignment.grade', compact(
            'assignment',
            'student',
            'submission',
            'existingGrade',
            'trainer'
        ));
    }

    public function storeGrade(Request $request, Assignment $assignment, $studentId)
    {
        // Manual student resolution since route model binding is failing
        $student = Student::find($studentId);



        // Verify assignment and student exist
        if (!$assignment || !$student) {
            return redirect()->route('trainer.assignment.index')->with('error', 'Assignment or student not found.');
        }

        $request->validate([
            'mark' => 'required|numeric|min:0|max:' . $assignment->mark,
            'feedback' => 'nullable|string|max:1000'
        ]);

        $trainerId = Auth::guard('trainer')->user()->id;

        // Verify trainer has access to this assignment
        $courseIds = CourseTrainer::where('trainer_id', $trainerId)->pluck('course_id');
        if (!$courseIds->contains($assignment->course_id)) {
            abort(403, 'Unauthorized access to this assignment.');
        }

        // Check if submission exists
        $submission = AssignmentAnswer::where('assignment_id', $assignment->id)
            ->where('student_id', $student->id)
            ->first();

        if (!$submission) {
            return redirect()->back()->with('error', 'No submission found for this student.');
        }

        try {
            // Update or create grade
            $feedback = AssignmentFeedback::updateOrCreate(
                [
                    'assignment_id' => $assignment->id,
                    'student_id' => $student->id,
                    'message_type' => 'grade'
                ],
                [
                    'trainer_id' => $trainerId,
                    'mark' => $request->mark,
                    'feedback' => $request->feedback,
                    'sender_type' => 'trainer'
                ]
            );

            // Fire event to check certificate eligibility
            if ($assignment->course) {
                event(new \App\Events\CourseCompletionEvent($student, $assignment->course, 'assignment'));
            }

            return redirect()->route('trainer.assignment.submissions', $assignment->id)
                ->with('success', 'Grade assigned successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Failed to assign grade. Please try again.');
        }
    }


}
