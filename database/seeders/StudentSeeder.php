<?php

namespace Database\Seeders;

use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Student::create([
            'name' => 'John',
            'avatar' => url('images/profile/student/student.jpg'),
            'slug' => Str::slug('John Doe'),
            'gender' => 'Male',
            'email' => 'sazzad@info.com',
            'password' => bcrypt('password'),
            'phone' => '01734527890',
            'address' => '123 Main St, Anytown, BD',
            'qualification' => 'Bachelor of Science',
            'country' => 'BD',
            'remember_token' => Str::random(64),
            'verified_at' => Carbon::now(),
        ]);

        Student::create([
            'name' => 'Nikita',
            'avatar' => url('images/profile/student/student-2.jpg'),
            'slug' => Str::slug('Nikita Chowhan'),
            'gender' => 'Female',
            'email' => 'student@info.com',
            'password' => bcrypt('password'),
            'phone' => '01334567890',
            'address' => '123 Main St, Anytown, BD',
            'qualification' => 'Bachelor of Science',
            'country' => 'IND',
            'remember_token' => Str::random(64),
            'verified_at' => Carbon::now(),
        ]);
    }
}
