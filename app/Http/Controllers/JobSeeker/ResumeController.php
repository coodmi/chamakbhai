<?php

namespace App\Http\Controllers\JobSeeker;

use App\Http\Controllers\Controller;
use App\Services\ResumeService;
use Illuminate\Http\Request;
use App\Models\Skill;
use App\Models\Resume;
use App\Models\JobSeeker;
use App\Http\Requests\ResumeUploadRequest;

class ResumeController extends Controller
{
    protected $resumeService;

    public function __construct(ResumeService $resumeService)
    {
        $this->resumeService = $resumeService;
    }

    public function create()
    {
        $skills = Skill::all();
        $jobSeeker = JobSeeker::findOrFail(auth()->id());
        $resume = Resume::where('job_seeker_id', $jobSeeker->id)->first();
        return view('frontend.userPanel.jobSeeker.resume.create', compact('skills', 'resume'));
    }

    public function view()
    {
        $jobSeeker = JobSeeker::findOrFail(auth()->id());
        $resume = Resume::where('job_seeker_id', $jobSeeker->id)->first();
        return view('frontend.userPanel.jobSeeker.resume.view', compact('resume'));
    }


    public function upload(ResumeUploadRequest $request)
    {
        $jobSeeker = JobSeeker::findOrFail(auth()->id());

        $resumeData = $this->resumeService->handleUpload($request, $jobSeeker);

        $resume = $this->resumeService->saveResume($resumeData);

        return view('frontend.userPanel.jobSeeker.resume.view', compact('resume'))
            ->with('success', 'Resume uploaded successfully!');
    }
}
