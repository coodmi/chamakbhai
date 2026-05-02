<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Testimonial;
use Illuminate\Support\Str;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $testimonials = [
            [
                'name' => 'John Doe',
                'designation' => 'Web Developer',
                'rating' => 5,
                'image' => 'path_to_image1.jpg',
                'content' => 'This is a great platform for learning and improving skills. Highly recommend it!',
            ],
            [
                'name' => 'Jane Smith',
                'designation' => 'Graphic Designer',
                'rating' => 4,
                'image' => 'path_to_image2.jpg',
                'content' => 'The courses were easy to follow, and I was able to improve my skills significantly.',
            ],
            [
                'name' => 'Mihir Shah',
                'designation' => 'SEO Specialist',
                'rating' => 5,
                'image' => 'path_to_image3.jpg',
                'content' => 'Excellent resources and support. My skills have greatly improved thanks to this platform.',
            ],
            [
                'name' => 'Emily Clark',
                'designation' => 'Content Writer',
                'rating' => 4,
                'image' => 'path_to_image4.jpg',
                'content' => 'A fantastic experience with great insights on writing and content creation. Very useful!',
            ],
            [
                'name' => 'Tefy Lara',
                'designation' => 'HR & Admin',
                'rating' => 4,
                'image' => 'path_to_image4.jpg',
                'content' => 'A fantastic experience with great insights on human resources. Very helpful!',
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create([
                'name' => $testimonial['name'],
                'designation' => $testimonial['designation'],
                'rating' => $testimonial['rating'],
                'image' => $testimonial['image'],
                'content' => $testimonial['content'],
            ]);
        }
    }
}
