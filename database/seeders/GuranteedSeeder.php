<?php

namespace Database\Seeders;

use App\Models\Guranteed;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GuranteedSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Guranteed::create([
            'heading' => 'Always a quality, reliable, professional service. Guaranteed.',
            'title' => 'Effortless Customization for Unforgettable Special Occasions',
            'button_text' => 'Request A Quote',
            'step_one' => 'Job Guarantee',
            'step_two' => 'Worldwide Network',
            'step_three' => 'Professional Instructors',
        ]);
    }
}
