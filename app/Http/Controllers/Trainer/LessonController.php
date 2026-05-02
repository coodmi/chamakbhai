<?php

namespace App\Http\Controllers\Trainer;

use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Http\Requests\LessonStoreRequest;
use App\Http\Requests\LessonUpdateRequest;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Lesson;
use App\Models\LessionTopic;
use App\Models\CourseTrainer;
use App\Services\LessonService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LessonController extends Controller
{
    public function index(){
        $trainerId = Auth::guard('trainer')->user()->id;

        // Get trainer's courses through CourseTrainer relationship
        $courseIds = CourseTrainer::where('trainer_id', $trainerId)->pluck('course_id');

        // Get lessons for courses the trainer is assigned to with course and module info
        $lessons = Lesson::with(['course', 'topics'])
            ->whereIn('course_id', $courseIds)
            ->orderBy('course_id')
            ->orderBy('module_number')
            ->orderBy('day_number')
            ->paginate(15);

        return view('frontend.userPanel.trainer.lessons.index', compact('lessons'));
    }

    public function create(){
        $trainerId = Auth::guard('trainer')->user()->id;

        // Get trainer's courses through CourseTrainer relationship
        $courseIds = CourseTrainer::where('trainer_id', $trainerId)->pluck('course_id');
        $courses = Course::whereIn('id', $courseIds)
            ->where('is_active', Constants::ISACTIVE)
            ->get();

        return view('frontend.userPanel.trainer.lessons.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $trainerId = Auth::guard('trainer')->user()->id;

        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'module_number' => 'required|integer|min:1',
            'day_number' => 'required|integer|min:1',
            'short_description' => 'required|string',
            'video' => 'nullable|string',
            'duration_minutes' => 'nullable|integer|min:1|max:999',
            'is_locked' => 'required|in:0,1',
            'topic_name' => 'required|string|max:255',
        ]);

        // Verify trainer owns this course
        $courseTrainer = CourseTrainer::where('trainer_id', $trainerId)
            ->where('course_id', $request->course_id)
            ->first();

        if (!$courseTrainer) {
            return redirect()->back()
                ->with('error', 'You do not have permission to add lessons to this course.');
        }

        try {
            // Create the lesson
            $lesson = Lesson::create([
                'course_id' => $request->course_id,
                'module_number' => $request->module_number,
                'day_number' => $request->day_number,
                'short_description' => $request->short_description,
                'video' => $request->video,
                'is_active' => true,
                'is_locked' => (bool) $request->is_locked,
                'duration_minutes' => $request->duration_minutes,
            ]);

            // Create lesson topic
            LessionTopic::create([
                'lession_id' => $lesson->id,
                'topic_name' => $request->topic_name,
            ]);

            return redirect()->route('trainer.lessons.index')
                ->with('success', 'Lesson created successfully.');

        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Error creating lesson: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(Lesson $lesson)
    {
        $trainerId = Auth::guard('trainer')->user()->id;

        // Verify trainer has access to this lesson
        $courseTrainer = CourseTrainer::where('trainer_id', $trainerId)
            ->where('course_id', $lesson->course_id)
            ->first();

        if (!$courseTrainer) {
            return redirect()->route('trainer.lessons.index')
                ->with('error', 'You do not have permission to view this lesson.');
        }

        $lesson->load(['course', 'topics']);

        return view('frontend.userPanel.trainer.lessons.show', compact('lesson'));
    }

    public function edit(Lesson $lesson)
    {
        $trainerId = Auth::guard('trainer')->user()->id;

        // Verify trainer has access to this lesson
        $courseTrainer = CourseTrainer::where('trainer_id', $trainerId)
            ->where('course_id', $lesson->course_id)
            ->first();

        if (!$courseTrainer) {
            return redirect()->route('trainer.lessons.index')
                ->with('error', 'You do not have permission to edit this lesson.');
        }

        // Get trainer's courses
        $courseIds = CourseTrainer::where('trainer_id', $trainerId)->pluck('course_id');
        $courses = Course::whereIn('id', $courseIds)->get();

        $lesson->load(['course', 'topics']);

        return view('frontend.userPanel.trainer.lessons.edit', compact('lesson', 'courses'));
    }

    public function update(Request $request, Lesson $lesson)
    {
        $trainerId = Auth::guard('trainer')->user()->id;

        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'module_number' => 'required|integer|min:1',
            'day_number' => 'required|integer|min:1',
            'short_description' => 'required|string',
            'video' => 'nullable|string',
            'duration_minutes' => 'nullable|integer|min:1|max:999',
            'is_locked' => 'required|in:0,1',
            'topic_name' => 'required|string|max:255',
        ]);

        // Verify trainer owns this course
        $courseTrainer = CourseTrainer::where('trainer_id', $trainerId)
            ->where('course_id', $request->course_id)
            ->first();

        if (!$courseTrainer) {
            return redirect()->back()
                ->with('error', 'You do not have permission to update this lesson.');
        }

        try {
            // Update the lesson
            $lesson->update([
                'course_id' => $request->course_id,
                'module_number' => $request->module_number,
                'day_number' => $request->day_number,
                'short_description' => $request->short_description,
                'video' => $request->video,
                'is_locked' => (bool) $request->is_locked,
                'duration_minutes' => $request->duration_minutes,
            ]);

            // Delete existing topics and create new one
            $lesson->topics()->delete();
            LessionTopic::create([
                'lession_id' => $lesson->id,
                'topic_name' => $request->topic_name,
            ]);

            return redirect()->route('trainer.lessons.index')
                ->with('success', 'Lesson updated successfully.');

        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating lesson: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(Lesson $lesson)
    {
        $trainerId = Auth::guard('trainer')->user()->id;

        // Verify trainer has access to this lesson
        $courseTrainer = CourseTrainer::where('trainer_id', $trainerId)
            ->where('course_id', $lesson->course_id)
            ->first();

        if (!$courseTrainer) {
            return redirect()->route('trainer.lessons.index')
                ->with('error', 'You do not have permission to delete this lesson.');
        }

        try {
            // Delete lesson topics first
            $lesson->topics()->delete();

            // Delete the lesson
            $lesson->delete();

            return redirect()->route('trainer.lessons.index')
                ->with('success', 'Lesson deleted successfully.');

        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Error deleting lesson: ' . $e->getMessage());
        }
    }

    // API endpoint to get modules for a course
    public function getModules(Request $request)
    {
        try {
            $courseId = $request->get('course_id');
            
            // Log the request for debugging
            Log::info('getModules called', ['course_id' => $courseId]);
            
            if (!$courseId) {
                return response()->json(['error' => 'Course ID is required'], 400);
            }
            
            $trainerId = Auth::guard('trainer')->user()->id;
            Log::info('Trainer ID', ['trainer_id' => $trainerId]);

            // Verify trainer has access to this course
            $courseTrainer = CourseTrainer::where('trainer_id', $trainerId)
                ->where('course_id', $courseId)
                ->first();

            if (!$courseTrainer) {
                Log::warning('Trainer not authorized for course', ['trainer_id' => $trainerId, 'course_id' => $courseId]);
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            $modules = CourseModule::where('course_id', $courseId)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(['module_number', 'module_title', 'sort_order']);
                
            Log::info('Modules found', ['count' => $modules->count(), 'modules' => $modules->toArray()]);

            return response()->json($modules);
            
        } catch (Exception $e) {
            Log::error('Error in getModules', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json(['error' => 'Server error: ' . $e->getMessage()], 500);
        }
    }
}
