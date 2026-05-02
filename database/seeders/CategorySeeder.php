<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Business & Management',
                'description' => 'Courses focused on business strategy, management skills, entrepreneurship, and leadership development.',
                'slug' => 'business-management',
                'icon' => 'fas fa-briefcase',
                'is_active' => true,
            ],
            [
                'name' => 'Technology & IT',
                'description' => 'Programming, web development, software engineering, cybersecurity, and IT infrastructure courses.',
                'slug' => 'technology-it',
                'icon' => 'fas fa-laptop-code',
                'is_active' => true,
            ],
            [
                'name' => 'Design & Creative Arts',
                'description' => 'Graphic design, UI/UX design, digital art, photography, and creative skills development.',
                'slug' => 'design-creative-arts',
                'icon' => 'fas fa-palette',
                'is_active' => true,
            ],
            [
                'name' => 'Language & Communication',
                'description' => 'Language learning, communication skills, public speaking, and writing courses.',
                'slug' => 'language-communication',
                'icon' => 'fas fa-comments',
                'is_active' => true,
            ],
            [
                'name' => 'Personal Development',
                'description' => 'Self-improvement, productivity, life skills, career development, and personal growth courses.',
                'slug' => 'personal-development',
                'icon' => 'fas fa-user-graduate',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $categoryData) {
            Category::updateOrCreate(
                ['slug' => $categoryData['slug']],
                $categoryData
            );
        }
    }
}
