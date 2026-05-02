<?php

namespace Database\Seeders;

use App\Models\WhatYouGet;
use Database\Factories\WhatyougetSeederFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WhatYouGetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        WhatYouGet::factory()->count(4)->create();
    }
}
