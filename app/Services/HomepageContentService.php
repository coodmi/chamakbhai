<?php

namespace App\Services;

use App\Models\HomepageSection;
use App\Models\HomepageFeature;
use App\Models\HomepageStatistic;
use Illuminate\Support\Facades\Cache;

class HomepageContentService
{
    /**
     * Get or create a homepage section
     */
    public function getSection($sectionName, $defaults = [])
    {
        return Cache::remember("homepage_section_{$sectionName}", 60 * 60, function () use ($sectionName, $defaults) {
            return HomepageSection::firstOrCreate(
                ['section_name' => $sectionName],
                array_merge([
                    'is_active' => true,
                    'sort_order' => 0
                ], $defaults)
            );
        });
    }

    /**
     * Update a homepage section
     */
    public function updateSection($sectionName, $data)
    {
        $section = HomepageSection::where('section_name', $sectionName)->first();
        
        if ($section) {
            $section->update($data);
        } else {
            $data['section_name'] = $sectionName;
            $section = HomepageSection::create($data);
        }

        // Clear cache
        Cache::forget("homepage_section_{$sectionName}");
        
        return $section;
    }

    /**
     * Get features for a specific section
     */
    public function getFeatures($sectionName)
    {
        return Cache::remember("homepage_features_{$sectionName}", 60 * 60, function () use ($sectionName) {
            return HomepageFeature::bySection($sectionName)
                ->active()
                ->ordered()
                ->get();
        });
    }

    /**
     * Create or update a feature
     */
    public function updateFeature($id, $data)
    {
        if ($id) {
            $feature = HomepageFeature::findOrFail($id);
            $feature->update($data);
        } else {
            $feature = HomepageFeature::create($data);
        }

        // Clear cache for the section
        if (isset($data['section_name'])) {
            Cache::forget("homepage_features_{$data['section_name']}");
        }
        
        return $feature;
    }

    /**
     * Delete a feature
     */
    public function deleteFeature($id)
    {
        $feature = HomepageFeature::findOrFail($id);
        $sectionName = $feature->section_name;
        $feature->delete();
        
        // Clear cache
        Cache::forget("homepage_features_{$sectionName}");
        
        return true;
    }

    /**
     * Get all statistics
     */
    public function getStatistics()
    {
        return Cache::remember('homepage_statistics', 60 * 60, function () {
            return HomepageStatistic::active()->ordered()->get();
        });
    }

    /**
     * Create or update a statistic
     */
    public function updateStatistic($id, $data)
    {
        if ($id) {
            $statistic = HomepageStatistic::findOrFail($id);
            $statistic->update($data);
        } else {
            $statistic = HomepageStatistic::create($data);
        }

        // Clear cache
        Cache::forget('homepage_statistics');
        
        return $statistic;
    }

    /**
     * Delete a statistic
     */
    public function deleteStatistic($id)
    {
        $statistic = HomepageStatistic::findOrFail($id);
        $statistic->delete();
        
        // Clear cache
        Cache::forget('homepage_statistics');
        
        return true;
    }

    /**
     * Get all sections with their active status
     */
    public function getAllSections()
    {
        return HomepageSection::ordered()->get();
    }

    /**
     * Bulk update section order
     */
    public function updateSectionsOrder($orders)
    {
        foreach ($orders as $sectionName => $order) {
            HomepageSection::where('section_name', $sectionName)
                ->update(['sort_order' => $order]);
        }

        // Clear all section caches
        $this->clearAllCache();
        
        return true;
    }

    /**
     * Clear all homepage content cache
     */
    public function clearAllCache()
    {
        $sections = ['instructors', 'statistics', 'success_stories', 'why_choose_us', 'cta', 'newsletter'];
        
        foreach ($sections as $section) {
            Cache::forget("homepage_section_{$section}");
            Cache::forget("homepage_features_{$section}");
        }
        
        Cache::forget('homepage_statistics');
        
        return true;
    }

    /**
     * Initialize default content
     */
    public function initializeDefaults()
    {
        // Initialize default sections
        $defaultSections = [
            'instructors' => [
                'title' => 'Meet Our Expert Instructors',
                'subtitle' => 'Learn from industry professionals with years of experience in Bangladesh and internationally',
                'is_active' => true,
                'sort_order' => 1
            ],
            'statistics' => [
                'title' => 'Our Impact',
                'subtitle' => 'Numbers that speak for our success',
                'is_active' => true,
                'sort_order' => 2
            ],
            'success_stories' => [
                'title' => 'Student Success Stories',
                'subtitle' => 'Real stories from students who transformed their careers with our courses',
                'is_active' => true,
                'sort_order' => 3
            ],
            'why_choose_us' => [
                'title' => 'Why Choose Us',
                'subtitle' => 'Discover what makes our platform the best choice for your learning journey in Bangladesh',
                'is_active' => true,
                'sort_order' => 4
            ],
            'cta' => [
                'title' => 'Ready to Start Your Learning Journey?',
                'subtitle' => 'Join thousands of Bangladeshi professionals who have transformed their careers. Start learning today and unlock your potential with our expert-led courses.',
                'is_active' => true,
                'sort_order' => 5
            ],
            'newsletter' => [
                'title' => 'Stay Updated with Latest Courses',
                'subtitle' => 'Subscribe to our newsletter and be the first to know about new courses, special offers, and career opportunities in Bangladesh.',
                'is_active' => true,
                'sort_order' => 6
            ]
        ];

        foreach ($defaultSections as $sectionName => $data) {
            HomepageSection::firstOrCreate(
                ['section_name' => $sectionName],
                $data
            );
        }

        // Initialize default statistics
        $this->initializeDefaultStatistics();

        // Initialize default features
        $this->initializeDefaultFeatures();

        return true;
    }

    /**
     * Initialize default statistics
     */
    private function initializeDefaultStatistics()
    {
        $defaultStats = [
            [
                'title' => 'Happy Students',
                'number' => '50K+',
                'label' => 'Happy Students',
                'description' => 'Across Bangladesh',
                'icon' => 'fas fa-users',
                'sort_order' => 1
            ],
            [
                'title' => 'Quality Courses',
                'number' => '500+',
                'label' => 'Quality Courses',
                'description' => 'Industry Relevant',
                'icon' => 'fas fa-book-open',
                'sort_order' => 2
            ],
            [
                'title' => 'Expert Instructors',
                'number' => '100+',
                'label' => 'Expert Instructors',
                'description' => 'Industry Professionals',
                'icon' => 'fas fa-chalkboard-teacher',
                'sort_order' => 3
            ],
            [
                'title' => 'Success Rate',
                'number' => '95%',
                'label' => 'Success Rate',
                'description' => 'Course Completion',
                'icon' => 'fas fa-certificate',
                'sort_order' => 4
            ]
        ];

        foreach ($defaultStats as $stat) {
            HomepageStatistic::firstOrCreate(
                ['title' => $stat['title']],
                $stat
            );
        }
    }

    /**
     * Initialize default features
     */
    private function initializeDefaultFeatures()
    {
        $defaultFeatures = [
            [
                'section_name' => 'why_choose_us',
                'title' => 'Expert Instructors',
                'description' => 'Learn from industry professionals with years of real-world experience in Bangladesh and internationally.',
                'icon' => 'fas fa-graduation-cap',
                'sort_order' => 1
            ],
            [
                'section_name' => 'why_choose_us',
                'title' => 'Industry Certificates',
                'description' => 'Earn recognized certificates that boost your career prospects in the Bangladeshi job market.',
                'icon' => 'fas fa-certificate',
                'sort_order' => 2
            ],
            [
                'section_name' => 'why_choose_us',
                'title' => 'Community Support',
                'description' => 'Join a vibrant community of learners and get support throughout your learning journey.',
                'icon' => 'fas fa-users',
                'sort_order' => 3
            ],
            [
                'section_name' => 'why_choose_us',
                'title' => 'Practical Projects',
                'description' => 'Work on real-world projects that prepare you for actual job requirements in Bangladesh.',
                'icon' => 'fas fa-laptop-code',
                'sort_order' => 4
            ],
            [
                'section_name' => 'why_choose_us',
                'title' => 'Flexible Learning',
                'description' => 'Study at your own pace with lifetime access to course materials and resources.',
                'icon' => 'fas fa-clock',
                'sort_order' => 5
            ],
            [
                'section_name' => 'why_choose_us',
                'title' => 'Job Placement',
                'description' => 'Get career guidance and job placement assistance to kickstart your professional journey.',
                'icon' => 'fas fa-briefcase',
                'sort_order' => 6
            ]
        ];

        foreach ($defaultFeatures as $feature) {
            HomepageFeature::firstOrCreate(
                [
                    'section_name' => $feature['section_name'],
                    'title' => $feature['title']
                ],
                $feature
            );
        }
    }
}
