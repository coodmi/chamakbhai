<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Skill;
use Illuminate\Support\Str;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            $skills = [
                ['name' => 'Web Development'],
                ['name' => 'Web Design'],
                ['name' => 'Graphic Design'],
                ['name' => 'Content Writing'],
                ['name' => 'SEO Optimization'],
                ['name' => 'Project Management'],
                ['name' => 'Digital Marketing'],
                ['name' => 'Data Analysis'],
                ['name' => 'Software Testing'],
                ['name' => 'UI/UX Design'],
                ['name' => 'Cybersecurity'],
                ['name' => 'Cloud Computing'],
            ];

        foreach ($skills as $skill) {
            Skill::create([
                'name' => $skill['name'],
                'slug' => Str::slug($skill['name']),
            ]);
        }
    }
}
