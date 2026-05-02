<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\LandingPage;
use Illuminate\Support\Str;

class LandingPageSeeder extends Seeder
{
    public function run(): void
    {
        $course = Course::query()->orderBy('id')->first();
        if (!$course) {
            $this->command?->warn('No courses found. Skipping LandingPageSeeder.');
            return;
        }

        $slug = Str::slug($course->slug ?? $course->title);
        $exists = LandingPage::where('slug', $slug)->exists();
        if ($exists) {
            $this->command?->info("Landing page already exists for slug: {$slug}");
            return;
        }

        LandingPage::create([
            'course_id' => $course->id,
            'slug' => $slug,
            'custom_title' => $course->title,
            'custom_description' => mb_substr(strip_tags($course->description), 0, 300),
            'highlights' => [
                'Hands-on projects and real-world examples',
                'Expert instructor with industry experience',
                'Lifetime access and updates',
                'Certificate upon completion'
            ],
            'cta_text' => 'Enroll Now',
            'cta_url' => null,
            'redirect_url' => url("/landing/{$slug}/thank-you"),
            'is_active' => true,
        ]);

        $this->command?->info("Sample landing page created at /landing/{$slug}");
    }
}
