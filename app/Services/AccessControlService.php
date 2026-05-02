<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Student;
use App\Models\StudentCourses;

class AccessControlService
{
    /**
     * Check if a student has access to a course
     */
    public function checkCourseAccess($student, $courseId)
    {
        if (!$student) {
            return [
                'has_access' => false,
                'access_type' => null,
                'reason' => 'not_logged_in'
            ];
        }

        $course = Course::find($courseId);
        if (!$course) {
            return [
                'has_access' => false,
                'access_type' => null,
                'reason' => 'course_not_found'
            ];
        }

        // Check subscription access
        if ($student->hasActiveSubscription()) {
            return [
                'has_access' => true,
                'access_type' => 'subscription',
                'reason' => 'active_subscription'
            ];
        }

        // Check direct purchase
        $purchasedCourse = StudentCourses::where('student_id', $student->getAttribute('id'))
            ->where('course_id', $courseId)
            ->first();

        if ($purchasedCourse) {
            return [
                'has_access' => true,
                'access_type' => 'purchase',
                'reason' => 'course_purchased'
            ];
        }

        return [
            'has_access' => false,
            'access_type' => null,
            'reason' => 'no_access'
        ];
    }

    /**
     * Check if a student has access to a specific lesson
     */
    public function checkLessonAccess($student, $lessonId)
    {
        $lesson = Lesson::with('course')->find($lessonId);
        
        if (!$lesson) {
            return [
                'has_access' => false,
                'reason' => 'lesson_not_found',
                'lesson' => null
            ];
        }

        // If lesson is not locked, it's accessible to everyone (preview)
        if (!($lesson->is_locked ?? true)) {
            return [
                'has_access' => true,
                'reason' => 'free_preview',
                'lesson' => $lesson,
                'access_type' => 'preview'
            ];
        }

        // If lesson is locked, check course access
        if (!$student) {
            return [
                'has_access' => false,
                'reason' => 'not_logged_in',
                'lesson' => $lesson,
                'requires_login' => true
            ];
        }

        $courseAccess = $this->checkCourseAccess($student, $lesson->course->getAttribute('id'));
        
        return [
            'has_access' => $courseAccess['has_access'],
            'reason' => $courseAccess['has_access'] ? $courseAccess['reason'] : 'no_course_access',
            'lesson' => $lesson,
            'access_type' => $courseAccess['access_type'],
            'course_access' => $courseAccess
        ];
    }

    /**
     * Get accessible lessons for a student in a course
     */
    public function getAccessibleLessons($student, $courseId)
    {
        $course = Course::with(['lessons' => function($query) {
            $query->where('is_active', true)
                  ->orderBy('module_number', 'asc')
                  ->orderBy('day_number', 'asc');
        }])->find($courseId);

        if (!$course) {
            return collect();
        }

        $courseAccess = $this->checkCourseAccess($student, $courseId);

        return $course->lessons->filter(function ($lesson) use ($student, $courseAccess) {
            // If lesson is not locked, it's accessible to everyone
            if (!($lesson->is_locked ?? true)) {
                return true;
            }

            // If lesson is locked, check if student has course access
            return $courseAccess['has_access'];
        });
    }

    /**
     * Get preview lessons for a course (unlocked lessons)
     */
    public function getPreviewLessons($courseId)
    {
        $course = Course::with(['lessons' => function($query) {
            $query->where('is_active', true)
                  ->where('is_locked', false)
                  ->orderBy('module_number', 'asc')
                  ->orderBy('day_number', 'asc');
        }])->find($courseId);

        return $course ? $course->lessons : collect();
    }

    /**
     * Check if a student can mark a lesson as complete
     */
    public function canMarkLessonComplete($student, $lessonId)
    {
        if (!$student) {
            return [
                'can_complete' => false,
                'reason' => 'not_logged_in'
            ];
        }

        $lessonAccess = $this->checkLessonAccess($student, $lessonId);
        
        if (!$lessonAccess['has_access']) {
            return [
                'can_complete' => false,
                'reason' => 'no_lesson_access'
            ];
        }

        return [
            'can_complete' => true,
            'reason' => 'access_granted'
        ];
    }

    /**
     * Get access summary for a student
     */
    public function getStudentAccessSummary($student)
    {
        if (!$student) {
            return [
                'has_subscription' => false,
                'purchased_courses' => 0,
                'accessible_courses' => 0,
                'subscription_status' => null
            ];
        }

        $hasSubscription = $student->hasActiveSubscription();
        $purchasedCourses = StudentCourses::where('student_id', $student->getAttribute('id'))->count();
        
        // If has subscription, all active courses are accessible
        $accessibleCourses = $hasSubscription 
            ? Course::where('is_active', true)->count()
            : $purchasedCourses;

        return [
            'has_subscription' => $hasSubscription,
            'purchased_courses' => $purchasedCourses,
            'accessible_courses' => $accessibleCourses,
            'subscription_status' => $hasSubscription ? 'active' : 'inactive'
        ];
    }

    /**
     * Generate access control messages for UI
     */
    public function getAccessMessage($accessResult, $context = 'lesson')
    {
        $messages = [
            'lesson' => [
                'not_logged_in' => 'Please login to access this lesson.',
                'lesson_not_found' => 'Lesson not found.',
                'free_preview' => 'This is a free preview lesson.',
                'no_course_access' => 'This lesson requires course purchase or subscription.',
                'active_subscription' => 'Access granted via subscription.',
                'course_purchased' => 'Access granted via course purchase.'
            ],
            'course' => [
                'not_logged_in' => 'Please login to access this course.',
                'course_not_found' => 'Course not found.',
                'no_access' => 'This course requires purchase or subscription.',
                'active_subscription' => 'Access granted via subscription.',
                'course_purchased' => 'Access granted via course purchase.'
            ]
        ];

        $reason = $accessResult['reason'] ?? 'unknown';
        return $messages[$context][$reason] ?? 'Access status unknown.';
    }

    /**
     * Get recommended action for access denial
     */
    public function getRecommendedAction($accessResult, $courseId = null)
    {
        $reason = $accessResult['reason'] ?? 'unknown';

        switch ($reason) {
            case 'not_logged_in':
                return [
                    'action' => 'login',
                    'url' => route('student.login'),
                    'text' => 'Login to Continue'
                ];
            
            case 'no_access':
            case 'no_course_access':
                $course = $courseId ? \App\Models\Course::find($courseId) : null;
                return [
                    'action' => 'purchase',
                    'url' => $course ? route('course.details', ['course' => $course->id, 'slug' => $course->slug]) : null,
                    'text' => 'Purchase Course or Get Subscription'
                ];
            
            default:
                return [
                    'action' => 'none',
                    'url' => null,
                    'text' => null
                ];
        }
    }
}
