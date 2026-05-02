<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentCourses;
use App\Models\CourseTrainer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function index()
    {
        try {
            $trainerId = Auth::guard('trainer')->user()->id;

            if (!$trainerId) {
                $students = collect()->paginate(15);
                return view('frontend.userPanel.trainer.students.index', compact('students'))
                    ->with('error', 'Authentication error. Please log in again.');
            }

            // Get trainer's courses
            $courseIds = CourseTrainer::where('trainer_id', $trainerId)->pluck('course_id');

            // If trainer has no courses, return empty result with informative message
            if ($courseIds->isEmpty()) {
                $students = collect()->paginate(15);
                return view('frontend.userPanel.trainer.students.index', compact('students'))
                    ->with('info', 'You do not have any courses assigned yet. Students will appear here once you have courses assigned.');
            }

            // Get students enrolled in trainer's courses
            $students = Student::whereHas('studentCourses', function($query) use ($courseIds) {
                $query->whereIn('course_id', $courseIds);
            })
            ->with(['studentCourses' => function($query) use ($courseIds) {
                $query->whereIn('course_id', $courseIds)->with(['course', 'batch']);
            }])
            ->paginate(15);

            return view('frontend.userPanel.trainer.students.index', compact('students'));
        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('Error in StudentController@index', [
                'trainer_id' => Auth::guard('trainer')->user()->id ?? 'unknown',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Return empty result with error message
            $students = collect()->paginate(15);
            return view('frontend.userPanel.trainer.students.index', compact('students'))
                ->with('error', 'Unable to load students list. Please try again later or contact support if the problem persists.');
        }
    }




}
