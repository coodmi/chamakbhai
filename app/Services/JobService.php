<?php

namespace App\Services;

use App\Models\Job\Job;
use Illuminate\Support\Str;
use App\Constants\Constants;
use App\Interfaces\CrudControllerInterface;
use App\Models\DreamJob;

class JobService implements CrudControllerInterface
{
    public function store($data)
    {
        $imageName = $this->imageStore($data, 'logo');
       //Store data
        $job = Job::create([
            //'user_id'=> auth()->guard('hr')->user()->id,
            'user_id'=> auth()->user()->id,
            'title' => $data->title,
            'slug' => Str::slug($data->title),
            'experience' => $data->experience,
            'salary_id' => $data->salary_id,
            'dept_id' => $data->dept_id,
            'company_id' => $data->company_id,
            'role_id' => $data->role_id,
            'location' => $data->location,
            'descriptions' => $data->descriptions,
            'job_descriptions' => $data->job_descriptions,
            'logo' => url('job/'.$imageName)
    ]);

        return $job;
    }

    public function edit($model)
    {
        return $model;
    }

    public function update($request, $data)
    {
        $imageName = $this->imageUpdate($request, 'logo', $data);
        
        $jobUpdate = $data->update([
            //'user_id'=> auth()->guard('hr')->user()->id,
            'user_id'=> auth()->user()->id,
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'experience' => $request->experience,
            'salary_id' => $request->salary_id,
            'dept_id' => $request->dept_id,
            'company_id' => $request->company_id,
            'role_id' => $request->role_id,
            'location' => $request->location,
            'descriptions' => $request->descriptions,
            'job_descriptions' => $request->job_descriptions
        ]);

        return $jobUpdate;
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

    public function destroy($model)
    {
        $model->delete();
        return $model;
    }

    protected function imageStore($request, $imageFileName)
    {
        $image = $request->file($imageFileName);
        $imageName = time().'.'.$image->extension();
        $image->move('job/', $imageName);

        return $imageName;
    }

    protected function imageUpdate($request, $imageFieldName, $job)
    {
            if ($request->hasFile($imageFieldName)) {
                $oldImage = $job->logo;
                if ($oldImage && file_exists(public_path('job/' . $oldImage))) {
                    unlink(public_path('job/' . $oldImage));
                }
                $image = $request->file($imageFieldName);
                $imageName = time() . '.' . $image->extension();
                $image->move('job/', $imageName);
                $job->logo = url('job/'.$imageName);

                return $imageName;
            }

            return url('job/'.$job->logo);
    }


    public function dreamJobStoreOrUpdate($request)
    {
        // Find the existing record or create a new instance
        $existingDreamJob = DreamJob::find(1) ?? new DreamJob;

        // Handle image upload/update only if a new image is provided
        if ($request->hasFile('image')) {
            $imageName = $this->imageUpdate($request, 'image', $existingDreamJob);
            $imagePath = url('job/' . $imageName);
        } else {
            // Retain the old image if no new image is provided
            $imagePath = $existingDreamJob->image;
        }

        // Use `updateOrCreate` to update or create the record
        $dreamJob = DreamJob::updateOrCreate(
            ['id' => 1],
            [
                'title' => $request->title,
                'description' => $request->description,
                'image' => $imagePath,
            ]
        );

        return $dreamJob;
    }

}
