<?php

namespace App\Services;

use App\Constants\Constants;
use App\Interfaces\CrudControllerInterface;
use App\Models\Course;
use App\Models\CourseProject;
use App\Models\CourseSupportTrainer;
use App\Models\CourseTrainer;
use App\Models\CourseWhatYouGet;
use App\Models\Trainer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;


class CourseService
{
    public function store(array $data, $request)
    {
        
        try {
            DB::beginTransaction(); // Start the transaction
        
            // Handle image upload
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '.' . $image->extension();
                $image->move('images/course/', $imageName);
                $imageUrl = url('images/course/' . $imageName);
            } else {
                $imageUrl = null; // Handle case when no image is uploaded
            }

            if ($request->hasFile('certificate')) {
                $certificate = $request->file('certificate');
                $certificateName = time() . '.' . $certificate->extension();
                $certificate->move('images/course/', $certificateName);
                $certificateUrl = url('images/course/' . $certificateName);
            } else {
                $certificateUrl = null; // Handle case when no image is uploaded
            }
        
            // Create the course
            $course = Course::create([
                'title' => $request->title,
                'slug' => Str::slug($request->title),
                'price' => $request->price,
                'discount_price' => $request->discount_price,
                'description' => $request->description,
                'start_date' => $request->start_date,
                'duration' => $request->duration,
                'batch_no' => $request->batch_no,
                'schedule' => $request->schedule,
                'image' => $imageUrl,
                'certificate' => $certificateUrl,
                'intro_video' => $request->intro_video,
                'type' => $request->type,
                'total_module' => $request->total_module,
                'total_class' => $request->total_class,
                'about' => $request->about,
                'facebook_group_link' => $request->facebook_group_link,
                'whats_app_link' => $request->whats_app_link,
                'category_id' => $request->category_id,
            ]);
        
            // Associate trainers with the course
            foreach ($request->trainer_id as $trainer) {
                CourseTrainer::create([
                    'course_id' => $course->id,
                    'trainer_id' => $trainer,
                ]);
            }
        
            // Associate support trainers with the course
            if($request->filled('support_trainer_id')){
                foreach ($request->support_trainer_id as $trainer) {
                    CourseSupportTrainer::create([
                        'course_id' => $course->id,
                        'support_trainer_id' => $trainer,
                    ]);
                }
            }
            
        
            // Add course projects
            foreach ($request->project_name as $name) {
                CourseProject::create([
                    'course_id' => $course->id,
                    'project_name' => $name,
                ]);
            }
        
            // Add what you get items
            foreach ($request->what_you_get as $name) {
                CourseWhatYouGet::create([
                    'course_id' => $course->id,
                    'what_you_get' => $name,
                ]);
            }
        
            DB::commit(); // Commit the transaction if everything is successful
        
            // Return the created course data or a success message
            return response()->json([
                'message' => 'Course created successfully',
                'course' => $course,
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction on error
        
            // Log the exception for debugging
            Log::error('Course creation failed: ' . $e->getMessage());
        
            // Return an error response
            return response()->json([
                'message' => 'Failed to create course',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function edit($model)
    {
        
    }

    public function update($course, $request)
    {
        DB::transaction(function () use ($course, $request) {
            
            // Handle image upload and deletion
            if (isset($request['image']) && $request['image']->isValid()) {
                if ($course->image && file_exists(public_path('images/course/' . $course->image))) {
                    unlink(public_path('images/course/' . $course->image));
                }
                $image = $request['image'];
                $imageName = time() . '.' . $image->extension();
                
                $image->move('images/course/', $imageName);
                $imageUrl = url('images/course/' . $imageName);
                $course['image'] = $imageUrl;
            }

            if (isset($request['certificate']) && $request['certificate']->isValid()) {
                if ($course->certificate && file_exists(public_path('images/course/' . $course->certificate))) {
                    unlink(public_path('images/course/' . $course->certificate));
                }
                $certificate = $request['certificate'];
                $certificateName = time() . '.' . $certificate->extension();
                
                $certificate->move('images/course/', $certificateName);
                $certificateUrl = url('images/course/' . $certificateName);
                $course['certificate'] = $certificateUrl;
            }
    
            // Update course details
            $course->update([
                'title' => $request['title'],
                'slug' => Str::slug($request['title']),
                'price' => $request['price'],
                'discount_price' => $request['discount_price'],
                'description' => $request['description'],
                'start_date' => $request['start_date'],
                'duration' => $request['duration'],
                'batch_no' => $request['batch_no'],
                'schedule' => $request['schedule'],
                'intro_video' => $request['intro_video'],
                'type' => $request['type'],
                'is_installment' => $request['is_installment'],
                'total_module' => $request['total_module'],
                'total_class' => $request['total_class'],
                'about' => $request['about'],
                'facebook_group_link' => $request['facebook_group_link'],
                'whats_app_link' => $request['whats_app_link'],
                'category_id' => $request['category_id'],
            ]);
    
            // Associate trainers with the course
            if ($request->filled('trainer_id')) {
                $trainers = (array) $request->input('trainer_id'); // Ensure it's always an array
            
                CourseTrainer::where('course_id', $course->id)->delete();
            
                foreach ($trainers as $trainer) {
                    CourseTrainer::updateOrCreate(
                        ['course_id' => $course->id, 'trainer_id' => $trainer],
                        ['course_id' => $course->id, 'trainer_id' => $trainer]
                    );
                }
            }
                       
    
            // Associate support trainers with the course
            if ($request->has('support_trainer_id')) {
                $support_trainers = (array) $request->input('support_trainer_id'); // Ensure it's always an array
            
                // Delete existing trainers before inserting new ones
                CourseSupportTrainer::where('course_id', $course->id)->delete();
            
                if (!empty($support_trainers)) {
                    foreach ($support_trainers as $trainer) {
                        CourseSupportTrainer::create([
                            'course_id' => $course->id,
                            'support_trainer_id' => $trainer,
                        ]);
                    }
                }
            } else {
                // If 'support_trainer_id' is missing, remove all existing records
                CourseSupportTrainer::where('course_id', $course->id)->delete();
            }
            
    
            // Add course projects
            CourseProject::where('course_id', $course->id)->delete();
            foreach ($request['project_name'] as $name) {
                CourseProject::create([
                    'course_id' => $course->id,
                    'project_name' => $name,
                ]);
            }
    
            // Add what-you-get items
            CourseWhatYouGet::where('course_id', $course->id)->delete();
            foreach ($request['what_you_get'] as $name) {
                CourseWhatYouGet::create([
                    'course_id' => $course->id,
                    'what_you_get' => $name,
                ]);
            }
        });
    }

    public function destroy($model)
    {
        $model->delete();
    }

    public function active($model)
    {
        $model->is_active = Constants::INACTIVE;
        $model->save();
        return $model;
    }

    public function inactive($model)
    {
        $model->is_active = Constants::ISACTIVE;
        $model->save();
        return $model;
    }
}
