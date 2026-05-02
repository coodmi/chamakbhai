<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Course;
use App\Models\StudentCourses;

class CourseAccessMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $student = auth()->guard('student')->user();

        // If no student is logged in, require login for all content
        if (!$student) {
            $returnUrl = urlencode($request->fullUrl());
            return redirect()->route('student.login', ['redirect_to' => $returnUrl])
                ->with('error', 'Please login to access course content.');
        }

        // Get course ID and lesson ID from route parameters
        $courseId = $request->route('courseId') ?? $request->route('course_id');
        $lessonId = $request->route('lessonId') ?? $request->route('lesson_id');

        if ($courseId) {
            $course = Course::find($courseId);

            if (!$course) {
                abort(404, 'Course not found');
            }

            // If accessing a specific lesson, check if it's free first
            if ($lessonId) {
                $lesson = \App\Models\Lesson::find($lessonId);

                if ($lesson) {
                    // Debug logging
                    \Log::info('CourseAccessMiddleware Debug', [
                        'lesson_id' => $lessonId,
                        'lesson_title' => $lesson->title ?? 'No title',
                        'is_locked_raw' => $lesson->is_locked,
                        'is_locked_type' => gettype($lesson->is_locked),
                        'is_locked_strict_false' => $lesson->is_locked === false,
                        'is_locked_loose_false' => $lesson->is_locked == false,
                        'student_id' => $student->id
                    ]);

                    // If lesson exists and is not locked (free), allow access for logged-in users
                    if ($lesson->is_locked === false) {
                        \Log::info('CourseAccessMiddleware: Allowing access to free lesson', ['lesson_id' => $lessonId]);
                        return $next($request);
                    }
                }
            }

            // For locked lessons or general course access, check course access
            $hasAccess = $this->checkCourseAccess($student, $course);

            \Log::info('CourseAccessMiddleware: Course access check', [
                'student_id' => $student->id,
                'course_id' => $course->id,
                'lesson_id' => $lessonId,
                'has_access' => $hasAccess,
                'has_subscription' => $student->hasActiveSubscription(),
                'purchased_course' => \App\Models\StudentCourses::where('student_id', $student->id)->where('course_id', $course->id)->exists()
            ]);

            if (!$hasAccess) {
                \Log::info('CourseAccessMiddleware: Access denied, redirecting to course details');
                return redirect()->route('course.details', ['course' => $course->id, 'slug' => $course->slug])
                    ->with('error', 'You need to purchase this course or get a subscription to access it.');
            }
        }

        return $next($request);
    }

    /**
     * Check if student has access to the course
     */
    private function checkCourseAccess($student, $course)
    {
        // Check if student has active subscription
        if ($student->hasActiveSubscription()) {
            return true;
        }

        // Check if student has purchased this specific course
        $purchasedCourse = StudentCourses::where('student_id', $student->getAttribute('id'))
            ->where('course_id', $course->getAttribute('id'))
            ->exists();

        return $purchasedCourse;
    }
}
