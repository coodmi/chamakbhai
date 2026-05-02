<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseProject;
use App\Models\CourseSupportTrainer;
use App\Models\CourseTrainer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courseData = [
            [
                'title' => 'Frontend Development',
                'price' => 1000.00,
                'discount_price' => 20.00,
                'start_date' => '2024-12-01',
                'duration' => '3 months',
                'batch_no' => '1',
                'schedule' => 'Sunday - Friday (Night 10:00 am - 12:30 pm)',
                'image' => url(asset("frontend/assets/images/course1.jpg")),
                'type' => 'recorded',
                'slug' => 'frontend-development',
            ],
            [
                'title' => 'Backend Development',
                'price' => 2000.00,
                'discount_price' => 20.00,
                'start_date' => '2024-12-01',
                'duration' => '6 months',
                'batch_no' => '1',
                'schedule' => 'Sunday - Friday (Night 10:00 am - 12:30 pm)',
                'image' => url(asset("frontend/assets/images/course2.jpg")),
                'type' => 'live',
                'slug' => 'backend-development',
            ],
            [
                'title' => 'Full stack Development',
                'price' => 3000.00,
                'discount_price' => 20.00,
                'start_date' => '2024-12-01',
                'duration' => '9 months',
                'batch_no' => '1',
                'schedule' => 'Sunday - Friday (Night 10:00 am - 12:30 pm)',
                'image' => url(asset("frontend/assets/images/course3.jpg")),
                'type' => 'live',
                'slug' => 'full-stack-development',
            ],
            [
                'title' => 'Cyber Security Fundamentals',
                'price' => 10000.00,
                'start_date' => '2024-12-01',
                'duration' => '9 months',
                'batch_no' => '1',
                'schedule' => 'Sunday - Friday (Night 10:00 am - 12:30 pm)',
                'image' => url(asset("frontend/assets/images/course2.jpg")),
                'type' => 'recorded',
                'slug' => 'cyber-security-fundamentals',
            ],
            [
                'title' => 'CCNA',
                'price' => 12000.00,
                'start_date' => '2024-12-01',
                'duration' => '3 months',
                'batch_no' => '1',
                'schedule' => 'Sunday - Friday (Night 10:00 am - 12:30 pm)',
                'image' => url(asset("frontend/assets/images/course1.jpg")),
                'type' => 'recorded',
                'slug' => 'ccna',
            ],
        ];
        
        $commonData = [
            'description' => 'লাইভে Webflow এর রিয়েল লাইফ প্রজেক্ট করে, Drag and Drop শিখে হ্যান্ডস অন এক্সপেরিয়েন্স, ইন্ডাস্ট্রি এক্সপার্টের লাইভ মাস্টারক্লাস, জব মার্কেট গাইডলাইন (মডিউল ১৫ তে), ওয়েবফ্লো টেম্পলেট তৈরি, মার্কেটপ্লেস থেকে ইনকাম (মডিউল ১৪) এবং জব/ইন্টার্নশিপের সুযোগ- সবকিছুই একসাথে এখন লাইভে, ওস্তাদের সাথে। কোন কোডিং নলেজের দরকার নেই।',
            'intro_video' => 'https://www.youtube.com/embed/JlVNRDWGml0?si=n8QRQXuuoFxOYhvD',
            'total_module' => 10,
            'total_class' => 12,
            'about' => 'Webflow কোনো রকেট সাইন্স না! কোডিং নলেজ না থাকলেও একজন প্রফেশনাল Webflow ডেভেলপার হওয়া শুধু একটু সময়ের ব্যাপার। কী ভাবছেন? জানা না থাকলে কী করবো? সমাধান আছে সেটারও! যার ধারণা একদমই শূন্য, সেও যেন শিখতে পারে Webflow, তাই আমরা কোর্সটি শুরুই করবো HTML ও CSS শেখানোর মাধ্যমে।',
        ];
        
        foreach ($courseData as $course) {
            $courseData = Course::create(array_merge($commonData, $course));

            //Course trainer
            CourseTrainer::create([
                'course_id' => $courseData->id,
                'trainer_id' => rand(1, 2)
            ]);

            //Course support trainer
            CourseSupportTrainer::create([
                'course_id' => $courseData->id,
                'support_trainer_id' => rand(1, 2)
            ]);

            // Course projects
            $projectNames = [
                'Portfolio Website Development',
                'E-commerce Platform Build',
                'Mobile App Interface Design',
                'Database Management System',
                'API Integration Project'
            ];

            $randomProjects = array_rand($projectNames, rand(2, 4));
            if (!is_array($randomProjects)) {
                $randomProjects = [$randomProjects];
            }

            foreach ($randomProjects as $projectIndex) {
                CourseProject::create([
                    'course_id' => $courseData->id,
                    'project_name' => $projectNames[$projectIndex]
                ]);
            }
        }
        
    }
}
