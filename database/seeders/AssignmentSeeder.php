<?php

namespace Database\Seeders;

use App\Models\Assignment;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AssignmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Assignment::create([
            'course_id' => 1,
            'content' => 'Your First Assignment',
            'deadline' => Carbon::now()->addDays(7)
        ]);
        Assignment::create([
            'course_id' => 2,
            'content' => 'Your First Assignment',
            'deadline' => Carbon::now()->addDays(7)
        ]);
        Assignment::create([
            'course_id' => 3,
            'content' => 'Your First Assignment',
            'deadline' => Carbon::now()->addDays(7)
        ]);
        Assignment::create([
            'course_id' => 4,
            'content' => 'Your First Assignment',
            'deadline' => Carbon::now()->addDays(7)
        ]);
        Assignment::create([
            'course_id' => 5,
            'content' => 'Your First Assignment',
            'deadline' => Carbon::now()->addDays(7)
        ]);
    }
}
