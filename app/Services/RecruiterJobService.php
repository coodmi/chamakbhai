<?php

namespace App\Services;

use App\Models\Job\Assesment;
use App\Models\Job\Job;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RecruiterJobService
{
    public function store($request){
        $imageUrl = null;
        if ($request->hasFile('logo')) {
            $picture = $request->file('logo');
            $fileName = time() . '.' . $picture->extension();  
            $picture->move(public_path('images/job/'), $fileName);
            $imageUrl = url('images/job/' . $fileName);
        }

        $job  = Job::create([
            'user_id' => Auth::guard('recruiter')->id(),
            'logo' => $imageUrl,
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'experience' => $request->experience,
            'salary_id' => $request->salary_id,
            'dept_id' => $request->dept_id,
            'company_id' => $request->company_id,
            'role_id' => $request->role_id,
            'location' => $request->location,
            'descriptions' => $request->descriptions,
            'job_descriptions' => $request->job_descriptions,
        ]);

        if ($request->has('question') && is_array($request->question)) {
            foreach ($request->question as $key => $question) {
                if (!empty($question) && !empty($request->answer[$key])) {
                    Assesment::create([
                        'job_id' => $job->id,
                        'question' => $question,
                        'answer' => $request->answer[$key],
                    ]);
                }
            }
        }
    }

    public function update($request, $job){
        $job = Job::findOrFail($job);

        if (isset($request['logo']) && $request['logo']->isValid()) {
            if ($job->logo) {
                $oldImagePath = public_path('images/job/' . basename($job->logo));
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
    
            $image = $request['logo'];
            $imageName = time() . '.' . $image->extension();
            $image->move(public_path('images/job'), $imageName);
            $job->logo = url('images/job/' . $imageName);
        }

        $job->update([
            'user_id' => Auth::guard('recruiter')->id(),
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'experience' => $request->experience,
            'salary_id' => $request->salary_id,
            'dept_id' => $request->dept_id,
            'company_id' => $request->company_id,
            'role_id' => $request->role_id,
            'location' => $request->location,
            'descriptions' => $request->descriptions,
            'job_descriptions' => $request->job_descriptions,
        ]);

        Assesment::where('job_id', $job->id)->delete();

        if ($request->has('question') && is_array($request->question)) {
            foreach ($request->question as $key => $question) {
                if (!empty($question) && !empty($request->answer[$key])) {
                    Assesment::create([
                        'job_id' => $job->id,
                        'question' => $question,
                        'answer' => $request->answer[$key],
                    ]);
                }
            }
        }
    }
}
