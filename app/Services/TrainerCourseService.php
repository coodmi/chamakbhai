<?php

namespace App\Services;

use App\Models\Course;
use Auth;
use Illuminate\Support\Str;
use App\Constants\Constants;

class TrainerCourseService
{
    public function store(array $data, $request)
    {
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'.'.$image->extension();
            $image->move(public_path('images/course/'), $imageName);
            $imageUrl = url('images/course/' . $imageName);
        }

        if ($request->hasFile('second_trainer_image')) {
            $secoundImage = $request->file('second_trainer_image');
            $secoundImageName = time().'.'.$secoundImage->extension();  
            $image->move('images/course/', $secoundImageName);
            $secondImageUrl = url('images/course/' . $secoundImageName);
        }

        Course::create([
            'trainer_id' => Auth::user()->id,
            'title' => $request->title,
            'price' => $request->price,
            'discount_price' => $request->discount_price,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'duration' => $request->duration,
            'batch_no' => $request->batch_no,
            'schedule' => $request->schedule,
            'support_instructor' => $request->support_instructor,
            'support_instructor_qualification' => $request->support_instructor_qualification,
            'second_instructor' => $request->second_instructor,
            'second_instructor_qualification' => $request->second_instructor_qualification,
            'image' => $imageUrl,
            'second_trainer_image' => $secondImageUrl,
            'intro_video' => $request->intro_video,
            'type' => $request->type,
            'total_module' => $request->total_module,
            'total_class' => $request->total_class,
            'about' => $request->about,
            'requirement' => $request->requirement,
            'projects' => $request->projects,
            'slug' => Str::slug($request->title)
        ]);

        return $data;
    }

    public function update($model, $data)
    {
        if(isset($data['image']) && $data['image']->isValid()){
            if ($model->image && file_exists(public_path('images/course/'.$model->image))) {
                unlink(public_path('images/course/'.$model->image));
            }
            $image = $data['image'];
            $imageName = time().'.'.$image->extension();
            $image->move(public_path('images/course/'), $imageName);
            $imageUrl = url('images/course/' . $imageName);
            $data['image'] = $imageUrl;
        }

        if(isset($data['second_trainer_image']) && $data['second_trainer_image']->isValid()){
            if ($model->second_trainer_image && file_exists(public_path('images/course/'.$model->second_trainer_image))) {
                unlink(public_path('images/course/'.$model->second_trainer_image));
            }
            $image = $data['second_trainer_image'];
            $imageName = time().'.'.$image->extension();  
            $image->move('images/course/', $imageName);
            $secondImageUrl = url('images/course/' . $imageName);
            $data['second_trainer_image'] = $secondImageUrl;
        }

        $model->fill($data);
        $model->save();
    }

    public function destroy($model)
    {
        $model->delete();
    }

    public function active($model)
    {
        $model->is_active = Constants::ISACTIVE;
        $model->save();
        return $model;
    }

    public function inactive($model)
    {
        $model->is_active = Constants::INACTIVE;
        $model->save();
        return $model;
    }



}
