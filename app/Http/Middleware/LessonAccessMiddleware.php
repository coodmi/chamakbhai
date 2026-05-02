<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Lesson;

class LessonAccessMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $student = auth()->guard('student')->user();

        // If no student is logged in, require login for all lessons
        if (!$student) {
            $returnUrl = urlencode($request->fullUrl());
            return redirect()->route('student.login', ['redirect_to' => $returnUrl])
                ->with('error', 'Please login to access lessons.');
        }

        // Get lesson ID from route parameters
        $lessonId = $request->route('lessonId') ?? $request->route('lesson_id') ?? $request->route('id');

        if ($lessonId) {
            $lesson = Lesson::with('course')->find($lessonId);

            if (!$lesson) {
                abort(404, 'Lesson not found');
            }

            // Check lesson access: free lessons require only login, locked lessons require purchase/subscription
            if ($lesson->is_locked ?? true) {
                // For locked lessons, check if student has course access
                if (!$lesson->isAccessibleTo($student)) {
                    $course = $lesson->course;
                    return redirect()->route('course.details', ['course' => $course->id, 'slug' => $course->slug])
                        ->with('error', 'This lesson requires course purchase or subscription to access.');
                }
            }
            // Free lessons (not locked) are accessible to any logged-in user
        }

        return $next($request);
    }
}
