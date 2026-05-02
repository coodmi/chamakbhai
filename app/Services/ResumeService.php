<?php

namespace App\Services;

use Illuminate\Http\Request;
use App\Models\Resume;
use App\Models\JobSeeker;

class ResumeService
{
    public function handleUpload(Request $request, $jobSeeker)
    {
        $existingResume = Resume::where('job_seeker_id', $jobSeeker->id)->first();

        $imageUrl = $existingResume ? $existingResume->profile_picture : null;
        if ($request->hasFile('profile_picture')) {
            $image = $request->file('profile_picture');
            $imageName = time() . '.' . $image->extension();
            $image->move(public_path('images/resume/'), $imageName);
            $imageUrl = url('images/resume/' . $imageName);
        }

        return [
            'job_seeker_id' => $jobSeeker->id,
            'name' => $jobSeeker->first_name . ' ' . $jobSeeker->last_name,
            'profile_picture' => $imageUrl,
            'profile' => $request->input('profile'),
            'phone' => $request->input('phone'),
            'email' => $request->input('email'),
            'address' => $request->input('address'),
            'website' => $request->input('website'),
            'education' => json_encode([
                'degree' => $request->input('degree'),
                'institute' => $request->input('institute'),
                'start' => $request->input('start'),
                'end' => $request->input('end'),
            ]),
            'work_experience' => json_encode([
                'position' => $request->input('position'),
                'company' => $request->input('company'),
                'work_start' => $request->input('work_start'),
                'work_end' => $request->input('work_end'),
                'job_point_1' => $request->input('job_point_1'),
                'job_point_2' => $request->input('job_point_2'),
                'job_point_3' => $request->input('job_point_3'),
            ]),
            'project' => json_encode([
                'name' => $request->input('project_name'),
                'description' => $request->input('project_description'),
            ]),
            'skills' => json_encode($request->input('skills')),
            'languages' => json_encode([
                'language' => $request->input('language'),
                'fluency' => $request->input('fluency'),
            ]),
        ];
    }


    public function saveResume(array $data)
    {
        return Resume::updateOrCreate(
            ['job_seeker_id' => $data['job_seeker_id']],
            $data
        );
    }
}
