<?php

namespace App\Services;

use App\Constants\Constants;
use App\Models\JobSeeker;
use App\Models\JobSeekerSkill;
use Illuminate\Support\Str;

class JobSeekerManageService
{
    public function edit(JobSeeker $jobSeeker)
    {
        return $jobSeeker;
    }

    public function store($request)
    {
        // Handle image upload
        $avatarName = $this->imageStore($request, 'avatar');
        $avatarUrl = $avatarName ? url('images/profile/jobSeeker/' . $avatarName) : null;

        // Create job seeker record
        $jobSeekerStore = JobSeeker::create([
            'first_name'    => $request->first_name,
            'last_name'     => $request->last_name,
            'slug'          => Str::slug($request->first_name . ' ' . $request->last_name),
            'gender'        => $request->gender,
            'designation'   => $request->designation,
            'email'         => $request->email,
            'password'      => bcrypt(12345678),
            'phone'         => $request->phone,
            'address'       => $request->address,
            'qualification' => $request->qualification,
            'country'       => $request->country,
            'avatar'        => $avatarUrl,
        ]);

        // Insert skills
        if (is_array($request->skills)) {
            foreach ($request->skills as $skill) {
                JobSeekerSkill::create([
                    'job_seeker_id' => $jobSeekerStore->id,
                    'skill_id'      => $skill,
                ]);
            }
        }
    }

    public function update($request, $data)
    {
        // Check if a new image is uploaded
        if ($request->hasFile('avatar')) {
            // Handle new image upload
            $avatarName = $this->imageUpdate($request, 'avatar', $data);
            $avatarUrl = url('images/profile/jobSeeker/' . $avatarName);
        } else {
            // Retain the old image if no new image is uploaded
            $avatarUrl = $data->avatar;
        }

        // Update job seeker details
        $data->update([
            'first_name'    => $request->first_name,
            'last_name'     => $request->last_name,
            'slug'          => Str::slug($request->first_name . ' ' . $request->last_name),
            'gender'        => $request->gender,
            'designation'   => $request->designation,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'address'       => $request->address,
            'qualification' => $request->qualification,
            'country'       => $request->country,
            'avatar'        => $avatarUrl,
        ]);

        // Delete existing skills for the job seeker
        JobSeekerSkill::where('job_seeker_id', $data->id)->delete();

        // Add updated skills
        if (is_array($request->skills)) {
            foreach ($request->skills as $skill) {
                JobSeekerSkill::create([
                    'job_seeker_id' => $data->id,
                    'skill_id'      => $skill,
                ]);
            }
        }

        return $data;
    }


    public function destroy($model)
    {
        $model->delete();
        return $model;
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

    protected function imageStore($request, $imageFileName)
    {
        $image = $request->file($imageFileName);
        $imageName = time().'.'.$image->extension();
        $image->move('images/profile/jobSeeker/', $imageName);

        return $imageName;
    }

    protected function imageUpdate($request, $imageFieldName, $jobSeeker)
    {
            // if user image is provided
        if ($request->hasFile($imageFieldName)) {
                $oldImage = $jobSeeker->avatar;
                if ($oldImage && file_exists(public_path('images/profile/jobSeeker/' . $oldImage))) {
                        unlink(public_path('images/profile/jobSeeker/' . $oldImage));
                }
                $image = $request->file($imageFieldName);
                $imageName = time() . '.' . $image->extension();
                $image->move('images/profile/jobSeeker/', $imageName);
                $jobSeeker->avatar = url('images/profile/jobSeeker/'.$imageName);

                return $imageName;
            }

        return url('images/profile/jobSeeker/'.$jobSeeker->avatar);
    }
}
