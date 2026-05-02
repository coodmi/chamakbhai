<?php

namespace Database\Seeders;

use App\Models\Job\RoleCategory;
use Database\Factories\RoleCategoryFactory;
use Illuminate\Database\Seeder;

class RoleCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RoleCategory::factory()->count(10)->create();
    }
}
