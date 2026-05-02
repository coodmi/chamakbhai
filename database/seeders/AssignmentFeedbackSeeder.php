<?php

namespace Database\Seeders;

use App\Models\AssignmentFeedback;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AssignmentFeedbackSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AssignmentFeedback::create([
            'assignment_id' => 1,
            'student_id' => 1,
            'feedback' => 'First feedback for this assignment',
        ]);
        AssignmentFeedback::create([
            'assignment_id' => 1,
            'student_id' => 2,
            'feedback' => 'Second feedback for this assignment',
        ]);
        AssignmentFeedback::create([
            'assignment_id' => 2,
            'student_id' => 1,
            'feedback' => 'First feedback for this assignment',
        ]);
        AssignmentFeedback::create([
            'assignment_id' => 2,
            'student_id' => 1,
            'feedback' => 'Second feedback for this assignment',
        ]);
        AssignmentFeedback::create([
            'assignment_id' => 3,
            'student_id' => 1,
            'feedback' => 'First feedback for this assignment',
        ]);
        AssignmentFeedback::create([
            'assignment_id' => 3,
            'student_id' => 1,
            'feedback' => 'Second feedback for this assignment',
        ]);
        AssignmentFeedback::create([
            'assignment_id' => 4,
            'student_id' => 1,
            'feedback' => 'First feedback for this assignment',
        ]);
        AssignmentFeedback::create([
            'assignment_id' => 4,
            'student_id' => 1,
            'feedback' => 'Second feedback for this assignment',
        ]);
        AssignmentFeedback::create([
            'assignment_id' => 5,
            'student_id' => 1,
            'feedback' => 'First feedback for this assignment',
        ]);
        AssignmentFeedback::create([
            'assignment_id' => 5,
            'student_id' => 1,
            'feedback' => 'Second feedback for this assignment',
        ]);
    }
}
