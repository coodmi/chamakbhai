<?php

namespace Database\Seeders;

use App\Models\Job\Assesment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AssesmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Assesment::create([
            'job_id' => '1',
            'question' => '2+2 = ?',
            'answer' => '4'
        ]);
    }
}
