<?php

namespace Database\Seeders;

use App\Models\FooterSection;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FooterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $aboutSection = FooterSection::create(['name' => 'About Us']);
        $companySection = FooterSection::create(['name' => 'Company']);
        $courseSection = FooterSection::create(['name' => 'Course']);
        $linksSection = FooterSection::create(['name' => 'Login Links']);
        $bottom_link = FooterSection::create(['name' => 'Footer bottom']);

        $aboutSection->children()->create(['name' => 'about', 'content' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam.']);
        $aboutSection->children()->create(['name' => 'facebook', 'content' => 'https://facebook.com/']);
        $aboutSection->children()->create(['name' => 'twitter', 'content' => 'https://twitter.com/']);
        $aboutSection->children()->create(['name' => 'instagram', 'content' => 'https://instagram.com/']);
        $aboutSection->children()->create(['name' => 'youtube', 'content' => 'https://youtube.com/']);

        $companySection->children()->create(['name' => 'Our Team', 'content' => 'https://example.com/team']);
        $companySection->children()->create(['name' => 'Our Mission', 'content' => 'https://example.com/mission']);
        $companySection->children()->create(['name' => 'Our Values', 'content' => 'https://example.com/values']);
        $companySection->children()->create(['name' => 'Contact Us', 'content' => 'https://example.com/contact']);

        $courseSection->children()->create(['name' => 'UI UX Design', 'content' => 'https://example.com/course/ux-design']);
        $courseSection->children()->create(['name' => 'Graphics Design', 'content' => 'https://example.com/course/graphics-design']);
        $courseSection->children()->create(['name' => 'Web Development', 'content' => 'https://example.com/course/web-development']);
        $courseSection->children()->create(['name' => 'Digital Marketing', 'content' => 'https://example.com/course/digital-darketing']);

        $linksSection->children()->create(['name' => 'Login as Student', 'content' => '/student-login']);
        $linksSection->children()->create(['name' => 'Login as Trainer', 'content' => '/trainer-login']);
        $linksSection->children()->create(['name' => 'Login as Job Seeker', 'content' => '/job-seeker-login']);
        $linksSection->children()->create(['name' => 'Login as Recruiter', 'content' => '/recruiter-login']);

        $bottom_link->children()->create(['name' => 'Privacy Policy', 'content' => 'https://example.com/privacy-policy']);
        $bottom_link->children()->create(['name' => 'Terms of Service', 'content' => 'https://example.com/terms-condition']);
        $bottom_link->children()->create(['name' => 'Refund Policy', 'content' => 'https://example.com/refund-policy']);
    }
}
