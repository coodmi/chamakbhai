<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Partner::create([
            'logo' => url(asset("frontend/assets/images/client1.png"))
        ]);
        Partner::create([
            'logo' => url(asset("frontend/assets/images/client2.png"))
        ]);
        Partner::create([
            'logo' => url(asset("frontend/assets/images/client3.png"))
        ]);
        Partner::create([
            'logo' => url(asset("frontend/assets/images/client4.png"))
        ]);
        Partner::create([
            'logo' => url(asset("frontend/assets/images/client5.png"))
        ]);
    }
}
