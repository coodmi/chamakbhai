<?php

namespace Database\Seeders;

use App\Models\StudentCourses;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentCoursesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        StudentCourses::create([
            'course_id' => 1,
            'student_id' => 1,
            'paid_amount' => 1600
        ]);
    }
}
