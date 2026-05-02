<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\User;
use Database\Factories\SalaryFactory;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(1)->create();
        $this->call(SliderSeeder::class);
        $this->call(PartnerSeeder::class);
        $this->call(WhatYouGetSeeder::class);
        $this->call(NeedSeeder::class);
        $this->call(SolutionSeeder::class);
        $this->call(CounterSeeder::class);
        $this->call(DepartmentSeeder::class);
        $this->call(SalarySeeder::class);
        $this->call(CompanyTypeSeerder::class);
        $this->call(RoleCategorySeeder::class);
        $this->call(TrainerSeeder::class);
        $this->call(CourseSeeder::class);
        $this->call(LessonSeeder::class);
        $this->call(RecruiterSeeder::class);
        $this->call(JobSeeder::class);
        $this->call(StudentSeeder::class);
        $this->call(JobSeekerSeeder::class);
        $this->call(StudentCoursesSeeder::class);
        $this->call(AssignmentSeeder::class);
        $this->call(AssignmentFeedbackSeeder::class);
        $this->call(SkillSeeder::class);
        $this->call(AssesmentSeeder::class);
        $this->call(TestimonialSeeder::class);
        $this->call(SubscriptionPlanSeeder::class);
        // $this->call(StudentSeeder::class);
    }
}
