<?php

namespace Database\Seeders;

use App\Models\Recruiter;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class RecruiterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Recruiter::create([
            'first_name' => 'Jhone',
            'last_name' => 'Doe',
            'slug' => 'jhone-doe',
            'gender' => 'male',
            'email' => 'example@mail.com',
            'password' => bcrypt(12345678),
            'phone' => '+1048237943',
            'address' => '12 avenue long streat, New York, USA',
            'qualification' => 'Founder & CEO of CrowdyFlow | Webflow Template Designer and Only Webflow Expert (Webflow Professional Partner) From Bangladesh',
            'country' => 'America',
            'avatar' => url(asset("frontend/assets/images/member2.jpg")),
            'remember_token' => Str::random(64),
            'verified_at' => Carbon::now(),
        ]);

        Recruiter::create([
            'first_name' => 'Megha',
            'last_name' => 'Dople',
            'slug' => 'megha-dople',
            'gender' => 'female',
            'email' => 'megha@mail.com',
            'password' => bcrypt(12345678),
            'phone' => '+9348237943',
            'address' => '10th avenue, local streat, Hariyana, India',
            'qualification' => 'Remote Webflow Developer at Onixlab | Ex Webflow Developer at Flowzai ',
            'country' => 'India',
            'avatar' => url(asset("frontend/assets/images/member1.jpg")),
            'remember_token' => Str::random(64),
            'verified_at' => Carbon::now(),
        ]);
    }
}
