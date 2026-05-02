<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Job\Job;


class JobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Job::factory()->count(40)->create();
    }
}