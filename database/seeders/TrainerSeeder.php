<?php

namespace Database\Seeders;

use App\Models\Trainer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class TrainerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Trainer::create([
            'first_name' => 'Abu',
            'last_name' => 'Bakar',
            'slug' => 'abu-bakar',
            'gender' => 'Male',
            'email' => 'abubakar@mail.com',
            'trainer_type' => true,
            'password' => bcrypt(12345678),
            'phone' => '+92348237943',
            'address' => '10th avenue, local streat, Hariyana, India',
            'qualification' => 'Remote Webflow Developer at Onixlab | Ex Webflow Developer at Flowzai ',
            'country' => 'Banagladesh',
            'avatar' => url(asset("frontend/assets/images/member1.jpg")),
            'remember_token' => Str::random(64),
            'verified_at' => Carbon::now(),
        ]);

        Trainer::create([
            'first_name' => 'Omar',
            'last_name' => 'Faruk',
            'slug' => 'omar-faruk',
            'gender' => 'Male',
            'email' => 'omarfaruk@mail.com',
            'trainer_type' => true,
            'password' => bcrypt(12345678),
            'phone' => '+96348237943',
            'address' => '10th avenue, local streat, Hariyana, India',
            'qualification' => 'Remote Webflow Developer at Onixlab | Ex Webflow Developer at Flowzai ',
            'country' => 'Banagladesh',
            'avatar' => url(asset("frontend/assets/images/member1.jpg")),
            'remember_token' => Str::random(64),
            'verified_at' => Carbon::now(),
        ]);

        Trainer::create([
            'first_name' => 'Jhone',
            'last_name' => 'Doe',
            'slug' => 'jhone-doe',
            'gender' => 'male',
            'email' => 'example@mail.com',
            'trainer_type' => false,
            'password' => bcrypt(12345678),
            'phone' => '+19048237943',
            'address' => '12 avenue long streat, New York, USA',
            'qualification' => 'Founder & CEO of CrowdyFlow | Webflow Template Designer and Only Webflow Expert (Webflow Professional Partner) From Bangladesh',
            'country' => 'America',
            'avatar' => url(asset("frontend/assets/images/member2.jpg")),
            'remember_token' => Str::random(64),
            'verified_at' => Carbon::now(),
        ]);

        Trainer::create([
            'first_name' => 'Megha',
            'last_name' => 'Dople',
            'slug' => 'megha-dople',
            'gender' => 'female',
            'email' => 'megha@mail.com',
            'trainer_type' => false,
            'password' => bcrypt(12345678),
            'phone' => '+93482379443',
            'address' => '10th avenue, local streat, Hariyana, India',
            'qualification' => 'Remote Webflow Developer at Onixlab | Ex Webflow Developer at Flowzai ',
            'country' => 'Pakisthan',
            'avatar' => url(asset("frontend/assets/images/member1.jpg")),
            'remember_token' => Str::random(64),
            'verified_at' => Carbon::now(),
        ]);
    }
}