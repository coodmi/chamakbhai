<?php

namespace App\Services;

use App\Constants\Constants;
use App\Models\Course;
use App\Models\DreamJob;
use App\Models\Guranteed;
use App\Models\Job\Job;
use App\Models\JobSeeker;
use App\Models\Need;
use App\Models\Partner;
use App\Models\Slider;
use App\Models\Solution;
use App\Models\Testimonial;
use App\Models\WhatYouGet;
use App\Models\Trainer;
use App\Models\Student;
use App\Models\StudentCourses;
use App\Models\Certificate;
use App\Models\HomepageSection;
use App\Models\HomepageFeature;
use App\Models\HomepageStatistic;
use Illuminate\Support\Facades\Cache;

class HomePageService
{
    public function sldiers()
    {
        return Slider::all();
    }

    public function partners()
    {
        return Partner::where('is_active', Constants::ISACTIVE)->get();
    }

    public function needs()
    {
        return Need::where('is_active', Constants::ISACTIVE)
        ->take(4)
        ->get();
    }

    public function solutions()
    {
        return Solution::where('is_active', Constants::ISACTIVE)->get();
    }

    public function recentJobs()
    {
        return Job::where('is_active', Constants::ISACTIVE)
        ->latest()
        ->take(6)
        ->get();
    }

    public function courses()
    {
        return Course::with(['reviews', 'category', 'activeBatch'])->select(['id', 'slug', 'title', 'price', 'discount_price', 'image', 'type', 'category_id'])
        ->where('is_active', Constants::ISACTIVE)
        ->latest()
        ->get();
    }

    public function testimonials()
    {
        return Testimonial::latest()
        ->take(5)
        ->get();
    }

    public function talents()
    {
        return JobSeeker::whereHas('resume', function ($query) {
                    $query->orderByRaw('JSON_LENGTH(skills) DESC');
                })
                ->with(['skills', 'resume'])
                ->take(4)
                ->get();
    }

    public function whatyouget()
    {
        return WhatYouGet::take(3)->get();
    }

    public function dreamJob()
    {
        return DreamJob::first();
    }

    public function candidates()
    {
        return JobSeeker::with('skills')->where('is_active', Constants::ISACTIVE)->get();
    }

    public function guranteed()
    {
        return Guranteed::first();
    }



    /**
     * Get featured instructors with their course counts and ratings
     */
    public function featuredInstructors()
    {
        // Check if dynamic content is enabled for instructors section
        $section = Cache::remember('homepage_section_instructors', 60 * 60, function () {
            return HomepageSection::where('section_name', 'instructors')->first();
        });
        
        // If section exists and is active, use dynamic settings
        if ($section && $section->is_active) {
            // Check if specific instructors are selected
            $selectedInstructorIds = $section->content['featured_instructors'] ?? [];
            
            if (!empty($selectedInstructorIds)) {
                // Use selected instructors
                return Trainer::whereIn('id', $selectedInstructorIds)
                    ->where('is_active', Constants::ISACTIVE)
                    ->withCount(['courseTrainers as courses_count'])
                    ->with(['courseTrainers.course' => function ($query) {
                        $query->where('is_active', Constants::ISACTIVE);
                    }])
                    ->get();
            } else {
                // Fallback to top instructors by course count
                return Trainer::where('is_active', Constants::ISACTIVE)
                    ->withCount(['courseTrainers as courses_count'])
                    ->with(['courseTrainers.course' => function ($query) {
                        $query->where('is_active', Constants::ISACTIVE);
                    }])
                    ->orderBy('courses_count', 'desc')
                    ->take(3)
                    ->get();
            }
        }
        
        // Fallback to original logic
        return Trainer::where('is_active', Constants::ISACTIVE)
            ->withCount(['courseTrainers as courses_count'])
            ->with(['courseTrainers.course' => function ($query) {
                $query->where('is_active', Constants::ISACTIVE);
            }])
            ->orderBy('courses_count', 'desc')
            ->take(3)
            ->get();
    }

    /**
     * Get enhanced statistics for the home page
     */
    public function enhancedStatistics()
    {
        // Try to get dynamic statistics first
        $dynamicStats = Cache::remember('homepage_statistics', 60 * 60, function () {
            return HomepageStatistic::active()->ordered()->get();
        });
        
        // If we have dynamic statistics, use them
        if ($dynamicStats->isNotEmpty()) {
            $stats = [];
            foreach ($dynamicStats as $stat) {
                $stats[] = [
                    'title' => $stat->title,
                    'number' => $stat->number,
                    'label' => $stat->label,
                    'description' => $stat->description,
                    'icon' => $stat->icon,
                ];
            }
            return $stats;
        }
        
        // Fallback to original logic
        $totalStudents = Student::count();
        $totalCourses = Course::where('is_active', Constants::ISACTIVE)->count();
        $totalInstructors = Trainer::where('is_active', Constants::ISACTIVE)->count();
        $totalCertificates = Certificate::count();
        $completedCourses = StudentCourses::count();

        // Calculate success rate (students who completed at least one course)
        $studentsWithCompletedCourses = StudentCourses::distinct('student_id')->count('student_id');
        $successRate = $totalStudents > 0 ? round(($studentsWithCompletedCourses / $totalStudents) * 100) : 0;

        return [
            [
                'title' => 'Happy Students',
                'number' => number_format($totalStudents) . '+',
                'label' => 'Happy Students',
                'description' => 'Across Bangladesh',
                'icon' => 'fas fa-users',
            ],
            [
                'title' => 'Quality Courses',
                'number' => $totalCourses . '+',
                'label' => 'Quality Courses',
                'description' => 'Industry Relevant',
                'icon' => 'fas fa-book-open',
            ],
            [
                'title' => 'Expert Instructors',
                'number' => $totalInstructors . '+',
                'label' => 'Expert Instructors',
                'description' => 'Industry Professionals',
                'icon' => 'fas fa-chalkboard-teacher',
            ],
            [
                'title' => 'Success Rate',
                'number' => $successRate . '%',
                'label' => 'Success Rate',
                'description' => 'Course Completion',
                'icon' => 'fas fa-certificate',
            ]
        ];
    }

    /**
     * Get testimonials with enhanced data for success stories
     */
    public function enhancedTestimonials()
    {
        // Check if dynamic content is enabled for success stories section
        $section = Cache::remember('homepage_section_success_stories', 60 * 60, function () {
            return HomepageSection::where('section_name', 'success_stories')->first();
        });
        
        // If section exists and is active, use dynamic settings
        if ($section && $section->is_active) {
            // For now, we still use the same logic but could customize based on section settings
            return Testimonial::latest()
                ->take(6)
                ->get();
        }
        
        // Fallback to original logic
        return Testimonial::latest()
            ->take(6)
            ->get();
    }

    /**
     * Get why choose us features (can be from a dedicated model or hardcoded)
     */
    public function whyChooseUsFeatures()
    {
        // Try to get dynamic features first
        $dynamicFeatures = Cache::remember('homepage_features_why_choose_us', 60 * 60, function () {
            return HomepageFeature::bySection('why_choose_us')
                ->active()
                ->ordered()
                ->get();
        });
        
        // If we have dynamic features, use them
        if ($dynamicFeatures->isNotEmpty()) {
            $features = [];
            foreach ($dynamicFeatures as $feature) {
                $features[] = [
                    'icon' => $feature->icon,
                    'title' => $feature->title,
                    'description' => $feature->description
                ];
            }
            return $features;
        }
        
        // Fallback to original logic
        return [
            [
                'icon' => 'fas fa-graduation-cap',
                'title' => 'Expert Instructors',
                'description' => 'Learn from industry professionals with years of real-world experience in Bangladesh and internationally.'
            ],
            [
                'icon' => 'fas fa-certificate',
                'title' => 'Industry Certificates',
                'description' => 'Earn recognized certificates that boost your career prospects in the Bangladeshi job market.'
            ],
            [
                'icon' => 'fas fa-users',
                'title' => 'Community Support',
                'description' => 'Join a vibrant community of learners and get support throughout your learning journey.'
            ],
            [
                'icon' => 'fas fa-laptop-code',
                'title' => 'Practical Projects',
                'description' => 'Work on real-world projects that prepare you for actual job requirements in Bangladesh.'
            ],
            [
                'icon' => 'fas fa-clock',
                'title' => 'Flexible Learning',
                'description' => 'Study at your own pace with lifetime access to course materials and resources.'
            ],
            [
                'icon' => 'fas fa-briefcase',
                'title' => 'Job Placement',
                'description' => 'Get career guidance and job placement assistance to kickstart your professional journey.'
            ]
        ];
    }
}
