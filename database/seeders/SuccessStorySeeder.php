<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SuccessStory;
use App\Models\Course;
use Illuminate\Support\Str;

class SuccessStorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = Course::take(5)->get();

        $stories = [
            [
                'student_name' => 'Shafayet Rana',
                'student_email' => 'shafayet@example.com',
                'designation' => 'Full Stack Developer',
                'company' => 'Tech Solutions Ltd',
                'location' => 'Dhaka, Bangladesh',
                'course_id' => $courses->first()?->id,
                'completion_date' => now()->subMonths(6),
                'testimonial_content' => 'Even though I come from a non-CS background, I felt that understanding data science would help me advance in my profession. After taking the Ostad Data Science course, I believed it would be tough for me to understand without prior knowledge. After taking the Ostad Data Science course, I learned that it is simple to crack and that they made it even easier.',
                'rating' => 5.0,
                'content_type' => 'video',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'video_platform' => 'youtube',
                'previous_role' => 'Junior Developer',
                'current_role' => 'Full Stack Developer',
                'salary_increase_percentage' => 150.00,
                'career_change_months' => 8,
                'skills_gained' => ['React', 'Node.js', 'MongoDB', 'Express.js'],
                'achievements' => ['Built 5+ production applications', 'Led a team of 3 developers', 'Increased company revenue by 25%'],
                'is_featured' => true,
                'is_published' => true,
                'category' => 'career_change',
                'display_order' => 1,
                'slug' => 'shafayet-rana-full-stack-developer'
            ],
            [
                'student_name' => 'Abu Hasan',
                'student_email' => 'abu@example.com',
                'designation' => 'Data Scientist',
                'company' => 'Analytics Pro',
                'location' => 'Chittagong, Bangladesh',
                'course_id' => $courses->skip(1)->first()?->id,
                'completion_date' => now()->subMonths(4),
                'testimonial_content' => 'The MERN stack course completely transformed my career. I went from being a complete beginner to landing my dream job as a full-stack developer. The hands-on projects and mentorship were invaluable.',
                'rating' => 4.8,
                'content_type' => 'mixed',
                'video_url' => 'https://vimeo.com/123456789',
                'video_platform' => 'vimeo',
                'previous_role' => 'Student',
                'current_role' => 'Data Scientist',
                'salary_increase_percentage' => 200.00,
                'career_change_months' => 6,
                'skills_gained' => ['Python', 'Machine Learning', 'Data Analysis', 'SQL'],
                'achievements' => ['Completed 10+ data science projects', 'Published research paper', 'Mentored 20+ students'],
                'is_featured' => true,
                'is_published' => true,
                'category' => 'career_change',
                'display_order' => 2,
                'slug' => 'abu-hasan-data-scientist'
            ],
            [
                'student_name' => 'Faisal Azam Siddiqui',
                'student_email' => 'faisal@example.com',
                'designation' => 'Senior Web Developer',
                'company' => 'Digital Agency',
                'location' => 'Sylhet, Bangladesh',
                'course_id' => $courses->skip(2)->first()?->id,
                'completion_date' => now()->subMonths(8),
                'testimonial_content' => 'This course was one of the best courses I have ever taken. The instructor was very knowledgeable and the course content was very well structured. I would highly recommend this course to anyone who wants to learn web development.',
                'rating' => 4.9,
                'content_type' => 'text',
                'previous_role' => 'Junior Developer',
                'current_role' => 'Senior Web Developer',
                'salary_increase_percentage' => 80.00,
                'career_change_months' => 12,
                'skills_gained' => ['Laravel', 'Vue.js', 'MySQL', 'AWS'],
                'achievements' => ['Promoted to senior level', 'Led 3 major projects', 'Reduced deployment time by 50%'],
                'is_featured' => false,
                'is_published' => true,
                'category' => 'promotion',
                'display_order' => 3,
                'slug' => 'faisal-azam-senior-developer'
            ],
            [
                'student_name' => 'Md Ashfaque Ul Hoque',
                'student_email' => 'ashfaque@example.com',
                'designation' => 'UI/UX Designer',
                'company' => 'Creative Studio',
                'location' => 'Rajshahi, Bangladesh',
                'course_id' => $courses->skip(3)->first()?->id,
                'completion_date' => now()->subMonths(3),
                'testimonial_content' => 'The Data Science program delivered by Ostad is perfect for me. I would recommend to anyone who might be interested to take the course.',
                'rating' => 4.7,
                'content_type' => 'text',
                'previous_role' => 'Graphic Designer',
                'current_role' => 'UI/UX Designer',
                'salary_increase_percentage' => 120.00,
                'career_change_months' => 5,
                'skills_gained' => ['Figma', 'Adobe XD', 'User Research', 'Prototyping'],
                'achievements' => ['Designed 15+ mobile apps', 'Improved user engagement by 40%', 'Won design award'],
                'is_featured' => false,
                'is_published' => true,
                'category' => 'skill_upgrade',
                'display_order' => 4,
                'slug' => 'ashfaque-ui-ux-designer'
            ],
            [
                'student_name' => 'Nayem Islam',
                'student_email' => 'nayem@example.com',
                'designation' => 'Freelance Developer',
                'company' => 'Self Employed',
                'location' => 'Khulna, Bangladesh',
                'course_id' => $courses->skip(4)->first()?->id,
                'completion_date' => now()->subMonths(2),
                'testimonial_content' => 'After completing the course, I started freelancing and now I earn more than my previous job. The practical projects helped me build a strong portfolio.',
                'rating' => 5.0,
                'content_type' => 'text',
                'previous_role' => 'Office Assistant',
                'current_role' => 'Freelance Developer',
                'salary_increase_percentage' => 300.00,
                'career_change_months' => 4,
                'skills_gained' => ['WordPress', 'PHP', 'JavaScript', 'SEO'],
                'achievements' => ['Completed 50+ freelance projects', 'Built personal brand', 'Earning $2000+ monthly'],
                'is_featured' => true,
                'is_published' => true,
                'category' => 'freelancing',
                'display_order' => 5,
                'slug' => 'nayem-islam-freelancer'
            ],
            [
                'student_name' => 'ARM Salahuddin',
                'student_email' => 'salahuddin@example.com',
                'designation' => 'Data Analyst',
                'company' => 'Business Intelligence Corp',
                'location' => 'Barisal, Bangladesh',
                'program_completed' => 'Data Science Certificate Program',
                'completion_date' => now()->subMonths(5),
                'testimonial_content' => 'The comprehensive curriculum and hands-on approach made complex data science concepts easy to understand. Now I can confidently work with big data and machine learning models.',
                'rating' => 4.6,
                'content_type' => 'text',
                'previous_role' => 'Accountant',
                'current_role' => 'Data Analyst',
                'salary_increase_percentage' => 180.00,
                'career_change_months' => 7,
                'skills_gained' => ['Python', 'R', 'Tableau', 'Statistics'],
                'achievements' => ['Automated reporting processes', 'Reduced analysis time by 60%', 'Trained 5 colleagues'],
                'is_featured' => false,
                'is_published' => true,
                'category' => 'career_change',
                'display_order' => 6,
                'slug' => 'salahuddin-data-analyst'
            ]
        ];

        foreach ($stories as $story) {
            SuccessStory::create($story);
        }
    }
}
