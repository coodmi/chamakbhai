<?php

namespace App\Services;

use App\Models\Course;
use App\Models\CourseProgress;
use App\Models\Lesson;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class ProgressTrackingService
{
    /**
     * Mark a lesson as completed for a student
     */
    public function markLessonCompleted($studentId, $lessonId, $watchTimeSeconds = 0)
    {
        try {
            DB::beginTransaction();

            // Check if progress already exists
            $existingProgress = CourseProgress::where('student_id', $studentId)
                ->where('lesson_id', $lessonId)
                ->first();

            if ($existingProgress) {
                // Update existing progress
                $existingProgress->update([
                    'is_completed' => true,
                    'completed_at' => now(),
                    'progress' => 100,
                    'watch_time_seconds' => max($existingProgress->watch_time_seconds, $watchTimeSeconds)
                ]);
                $progress = $existingProgress;
            } else {
                // Create new progress record
                $progress = CourseProgress::create([
                    'student_id' => $studentId,
                    'lesson_id' => $lessonId,
                    'progress' => 100,
                    'is_completed' => true,
                    'completed_at' => now(),
                    'watch_time_seconds' => $watchTimeSeconds
                ]);
            }

            DB::commit();

            // Fire event to check certificate eligibility
            $lesson = \App\Models\Lesson::find($lessonId);
            if ($lesson && $lesson->course) {
                $student = \App\Models\Student::find($studentId);
                if ($student) {
                    event(new \App\Events\CourseCompletionEvent($student, $lesson->course, 'lesson'));
                }
            }

            return $progress;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Update lesson watch time
     */
    public function updateWatchTime($studentId, $lessonId, $watchTimeSeconds)
    {
        $progress = CourseProgress::where('student_id', $studentId)
            ->where('lesson_id', $lessonId)
            ->first();

        if ($progress) {
            $progress->update([
                'watch_time_seconds' => max($progress->watch_time_seconds, $watchTimeSeconds)
            ]);
        } else {
            CourseProgress::create([
                'student_id' => $studentId,
                'lesson_id' => $lessonId,
                'progress' => 0,
                'watch_time_seconds' => $watchTimeSeconds
            ]);
        }
    }

    /**
     * Get comprehensive progress data for a student's course
     */
    public function getCourseProgressData($courseId, $studentId)
    {
        $course = Course::with(['lessons' => function($query) {
            $query->where('is_active', true)
                  ->orderBy('module_number', 'asc')
                  ->orderBy('day_number', 'asc');
        }])->findOrFail($courseId);

        $student = Student::findOrFail($studentId);

        // Get all progress records for this course
        $progressRecords = CourseProgress::where('student_id', $studentId)
            ->whereIn('lesson_id', $course->lessons->pluck('id'))
            ->get()
            ->keyBy('lesson_id');

        // Calculate overall progress
        $totalLessons = $course->lessons->count();
        $completedLessons = $progressRecords->where('is_completed', true)->count();
        $progressPercentage = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;

        // Calculate total watch time
        $totalWatchTime = $progressRecords->sum('watch_time_seconds');

        // Get lesson-wise progress
        $lessonProgress = $course->lessons->map(function ($lesson) use ($progressRecords, $student) {
            $progress = $progressRecords->get($lesson->id);
            
            return [
                'lesson_id' => $lesson->id,
                'lesson_title' => $lesson->topics->first()->topic_name ?? 'Lesson ' . $lesson->day_number,
                'module_number' => $lesson->module_number,
                'day_number' => $lesson->day_number,
                'duration_minutes' => $lesson->duration_minutes,
                'is_accessible' => $lesson->isAccessibleTo($student),
                'is_completed' => $progress ? $progress->is_completed : false,
                'completed_at' => $progress ? $progress->completed_at : null,
                'watch_time_seconds' => $progress ? $progress->watch_time_seconds : 0,
                'progress_percentage' => $progress ? $progress->getProgressPercentage() : 0,
                'is_locked' => $lesson->is_locked ?? false
            ];
        });

        // Get next lesson to study
        $nextLesson = $course->getNextLessonForStudent($student);

        return [
            'course_id' => $courseId,
            'student_id' => $studentId,
            'total_lessons' => $totalLessons,
            'completed_lessons' => $completedLessons,
            'progress_percentage' => $progressPercentage,
            'total_watch_time_seconds' => $totalWatchTime,
            'total_watch_time_formatted' => $this->formatWatchTime($totalWatchTime),
            'is_course_completed' => $progressPercentage >= 100,
            'certificate_eligible' => $course->isCertificateEligible($student),
            'estimated_completion_time' => $course->getEstimatedCompletionTime(),
            'next_lesson' => $nextLesson ? [
                'id' => $nextLesson->id,
                'title' => $nextLesson->topics->first()->topic_name ?? 'Lesson ' . $nextLesson->day_number,
                'module_number' => $nextLesson->module_number,
                'day_number' => $nextLesson->day_number
            ] : null,
            'lesson_progress' => $lessonProgress
        ];
    }

    /**
     * Get progress statistics for multiple courses
     */
    public function getStudentProgressSummary($studentId)
    {
        $student = Student::findOrFail($studentId);
        
        // Get all enrolled courses
        $enrolledCourses = $student->studentCourses()->with('course')->get();
        
        $summary = [
            'total_courses' => $enrolledCourses->count(),
            'completed_courses' => 0,
            'in_progress_courses' => 0,
            'not_started_courses' => 0,
            'total_lessons_completed' => 0,
            'total_watch_time_seconds' => 0,
            'certificates_earned' => 0,
            'courses' => []
        ];

        foreach ($enrolledCourses as $enrollment) {
            $course = $enrollment->course;
            $progressData = $this->getCourseProgressData($course->id, $studentId);
            
            if ($progressData['progress_percentage'] >= 100) {
                $summary['completed_courses']++;
                if ($progressData['certificate_eligible']) {
                    $summary['certificates_earned']++;
                }
            } elseif ($progressData['progress_percentage'] > 0) {
                $summary['in_progress_courses']++;
            } else {
                $summary['not_started_courses']++;
            }
            
            $summary['total_lessons_completed'] += $progressData['completed_lessons'];
            $summary['total_watch_time_seconds'] += $progressData['total_watch_time_seconds'];
            
            $summary['courses'][] = [
                'course_id' => $course->id,
                'course_title' => $course->title,
                'progress_percentage' => $progressData['progress_percentage'],
                'completed_lessons' => $progressData['completed_lessons'],
                'total_lessons' => $progressData['total_lessons'],
                'last_accessed' => $enrollment->updated_at
            ];
        }

        $summary['total_watch_time_formatted'] = $this->formatWatchTime($summary['total_watch_time_seconds']);

        return $summary;
    }

    /**
     * Format watch time in a human-readable format
     */
    private function formatWatchTime($seconds)
    {
        if ($seconds < 60) {
            return $seconds . 's';
        }

        $minutes = floor($seconds / 60);
        $remainingSeconds = $seconds % 60;

        if ($minutes < 60) {
            return $minutes . 'm' . ($remainingSeconds > 0 ? ' ' . $remainingSeconds . 's' : '');
        }

        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;

        return $hours . 'h' . ($remainingMinutes > 0 ? ' ' . $remainingMinutes . 'm' : '');
    }

    /**
     * Reset progress for a lesson (admin function)
     */
    public function resetLessonProgress($studentId, $lessonId)
    {
        CourseProgress::where('student_id', $studentId)
            ->where('lesson_id', $lessonId)
            ->delete();
    }

    /**
     * Reset all progress for a course (admin function)
     */
    public function resetCourseProgress($studentId, $courseId)
    {
        $course = Course::findOrFail($courseId);
        $lessonIds = $course->lessons()->pluck('id');

        CourseProgress::where('student_id', $studentId)
            ->whereIn('lesson_id', $lessonIds)
            ->delete();
    }

    /**
     * Get leaderboard data for a course
     */
    public function getCourseLeaderboard($courseId, $limit = 10)
    {
        $course = Course::findOrFail($courseId);
        $lessonIds = $course->lessons()->where('is_active', true)->pluck('id');

        $leaderboard = DB::table('course_progress')
            ->select('student_id', 
                DB::raw('COUNT(CASE WHEN is_completed = 1 THEN 1 END) as completed_lessons'),
                DB::raw('SUM(watch_time_seconds) as total_watch_time'),
                DB::raw('MAX(completed_at) as last_completion'))
            ->whereIn('lesson_id', $lessonIds)
            ->groupBy('student_id')
            ->orderByDesc('completed_lessons')
            ->orderByDesc('total_watch_time')
            ->limit($limit)
            ->get();

        // Attach student information
        $studentIds = $leaderboard->pluck('student_id');
        $students = Student::whereIn('id', $studentIds)->get()->keyBy('id');

        return $leaderboard->map(function ($entry) use ($students, $course) {
            $student = $students->get($entry->student_id);
            $progressPercentage = $course->lessons->count() > 0 
                ? round(($entry->completed_lessons / $course->lessons->count()) * 100) 
                : 0;

            return [
                'student_id' => $entry->student_id,
                'student_name' => $student ? $student->name : 'Unknown',
                'completed_lessons' => $entry->completed_lessons,
                'total_lessons' => $course->lessons->count(),
                'progress_percentage' => $progressPercentage,
                'total_watch_time' => $this->formatWatchTime($entry->total_watch_time),
                'last_completion' => $entry->last_completion
            ];
        });
    }
}
