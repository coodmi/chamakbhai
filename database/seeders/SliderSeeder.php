<?php

namespace Database\Seeders;

use App\Models\Slider;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Slider::create([
            'header' => 'Looking for a Jobs',
            'image' => url(asset("frontend/assets/images/bg1.jpg")),
            'content' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Nobis pariatur quibusdam ipsam mollitia illo architecto doloremque voluptatum minus esse quos!'
        ]);
        Slider::create([
            'header' => 'Looking for a Jobs',
            'image' => url(asset("frontend/assets/images/bg1.jpg")),
            'content' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Nobis pariatur quibusdam ipsam mollitia illo architecto doloremque voluptatum minus esse quos!'
        ]);
        Slider::create([
            'header' => 'Looking for a Jobs',
            'image' => url(asset("frontend/assets/images/bg1.jpg")),
            'content' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Nobis pariatur quibusdam ipsam mollitia illo architecto doloremque voluptatum minus esse quos!'
        ]);
    }
}
