<?php

namespace Database\Seeders;

use App\Models\Job\CompanyType;
use Illuminate\Database\Seeder;

class CompanyTypeSeerder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CompanyType::factory()->count(10)->create();
    }
}