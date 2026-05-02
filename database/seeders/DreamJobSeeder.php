<?php

namespace Database\Seeders;

use App\Constants\Constants;
use App\Models\DreamJob;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DreamJobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DreamJob::create([
            'title' => 'Ready for your dream job ?',
            'description' => 'An innovative and detail-oriented software developer with a passion for creating efficient, scalable, and user-friendly applications. Adept at solving complex technical challenges and collaborating within cross-functional teams. Committed to continuous learning and staying up-to-date with the latest technologies to deliver top-tier solutions.',
            'image' => Constants::DEFAULT_JOB_IMAGE_PATH
        ]);
    }
}
