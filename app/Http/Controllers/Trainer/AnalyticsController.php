<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentAnswer;
use App\Models\CourseTrainer;
use App\Models\Lesson;
use App\Models\StudentCourses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $trainerId = Auth::guard('trainer')->user()->id;
        
        // Get trainer's courses
        $trainerCourses = CourseTrainer::where('trainer_id', $trainerId)
            ->with('course')
            ->get();
        
        $courseIds = $trainerCourses->pluck('course_id');
        
        // Basic statistics
        $stats = [
            'total_courses' => $trainerCourses->count(),
            'total_students' => StudentCourses::whereIn('course_id', $courseIds)->distinct('student_id')->count(),
            'total_lessons' => Lesson::whereIn('course_id', $courseIds)->count(),
            'total_assignments' => Assignment::whereIn('course_id', $courseIds)->count(),
        ];
        
        // Student enrollment by course
        $enrollmentData = DB::table('student_courses')
            ->join('courses', 'student_courses.course_id', '=', 'courses.id')
            ->whereIn('student_courses.course_id', $courseIds)
            ->select('courses.title', DB::raw('count(*) as student_count'))
            ->groupBy('courses.id', 'courses.title')
            ->get();
        
        // Assignment submission rates
        $assignmentStats = Assignment::whereIn('course_id', $courseIds)
            ->withCount(['answer as submission_count'])
            ->with('course:id,title')
            ->get()
            ->map(function($assignment) {
                $totalStudents = StudentCourses::where('course_id', $assignment->course_id)->count();
                $submissionRate = $totalStudents > 0 ? ($assignment->submission_count / $totalStudents) * 100 : 0;
                
                return [
                    'assignment_id' => $assignment->id,
                    'course_title' => $assignment->course->title,
                    'content' => substr($assignment->content, 0, 50) . '...',
                    'total_students' => $totalStudents,
                    'submissions' => $assignment->submission_count,
                    'submission_rate' => round($submissionRate, 1),
                ];
            });
        
        // Recent activity
        $recentSubmissions = AssignmentAnswer::whereHas('assignment', function($q) use ($courseIds) {
            $q->whereIn('course_id', $courseIds);
        })
        ->with(['student:id,name,email', 'assignment.course:id,title'])
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get();
        
        // Monthly enrollment trend (last 6 months)
        $monthlyEnrollments = DB::table('student_courses')
            ->whereIn('course_id', $courseIds)
            ->where('created_at', '>=', now()->subMonths(6))
            ->select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as enrollments')
            )
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get()
            ->map(function($item) {
                return [
                    'month' => date('M Y', mktime(0, 0, 0, $item->month, 1, $item->year)),
                    'enrollments' => $item->enrollments
                ];
            });
        
        // Course performance
        $coursePerformance = $trainerCourses->map(function($courseTrainer) {
            $course = $courseTrainer->course;
            $studentCount = StudentCourses::where('course_id', $course->id)->count();
            $lessonCount = Lesson::where('course_id', $course->id)->count();
            $assignmentCount = Assignment::where('course_id', $course->id)->count();
            
            // Calculate average assignment completion rate
            $assignments = Assignment::where('course_id', $course->id)->withCount('answer')->get();
            $avgCompletionRate = 0;
            
            if ($assignments->count() > 0 && $studentCount > 0) {
                $totalCompletionRate = $assignments->sum(function($assignment) use ($studentCount) {
                    return $studentCount > 0 ? ($assignment->answer_count / $studentCount) * 100 : 0;
                });
                $avgCompletionRate = $totalCompletionRate / $assignments->count();
            }
            
            return [
                'course_id' => $course->id,
                'title' => $course->title,
                'students' => $studentCount,
                'lessons' => $lessonCount,
                'assignments' => $assignmentCount,
                'completion_rate' => round($avgCompletionRate, 1),
            ];
        });
        
        return view('frontend.userPanel.trainer.analytics.index', compact(
            'stats',
            'enrollmentData',
            'assignmentStats',
            'recentSubmissions',
            'monthlyEnrollments',
            'coursePerformance',
            'trainerCourses'
        ));
    }
}
