<?php

namespace Database\Seeders;

use App\Models\Lesson;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Lesson::create([
            'course_id'  => 1,
            'module_number'  => 1,
            'day_number' => 1,
            'short_description'  => 'HTML কী? | HTML এলিমেন্ট  | HTML এট্রিবিউটস  | হেডিং ট্যাগস | প্যারেগ্রাফ ট্যাগ | ইমেজ ট্যাগ | ডিভ ব্লক | ক্লাস ও আইডি | সিম্পেল লে-আউট | CSS কী? | CSS সিনট্যাক্স | CSS সিলেক্টর | CSS ডিসপ্লে প্রোপার্টি | CSS ফ্লেক্স বক্স | CSS গ্রিড',
            'video'  => 'https://www.youtube.com/embed/JlVNRDWGml0?si=n8QRQXuuoFxOYhvD'
        ]);

        Lesson::create([
            'course_id'  => 2,
            'module_number'  => 2,
            'day_number' => 2,
            'short_description'  => 'HTML কী? | HTML এলিমেন্ট  | HTML এট্রিবিউটস  | হেডিং ট্যাগস | প্যারেগ্রাফ ট্যাগ | ইমেজ ট্যাগ | ডিভ ব্লক | ক্লাস ও আইডি | সিম্পেল লে-আউট | CSS কী? | CSS সিনট্যাক্স | CSS সিলেক্টর | CSS ডিসপ্লে প্রোপার্টি | CSS ফ্লেক্স বক্স | CSS গ্রিড',
            'video'  => 'https://www.youtube.com/embed/JlVNRDWGml0?si=n8QRQXuuoFxOYhvD'
        ]);
        Lesson::create([
            'course_id'  => 3,
            'module_number'  => 3,
            'day_number' => 3,
            'short_description'  => 'HTML কী? | HTML এলিমেন্ট  | HTML এট্রিবিউটস  | হেডিং ট্যাগস | প্যারেগ্রাফ ট্যাগ | ইমেজ ট্যাগ | ডিভ ব্লক | ক্লাস ও আইডি | সিম্পেল লে-আউট | CSS কী? | CSS সিনট্যাক্স | CSS সিলেক্টর | CSS ডিসপ্লে প্রোপার্টি | CSS ফ্লেক্স বক্স | CSS গ্রিড',
            'video'  => 'https://www.youtube.com/embed/JlVNRDWGml0?si=n8QRQXuuoFxOYhvD'
        ]);

        
    }
}
