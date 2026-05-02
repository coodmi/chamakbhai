<?php

namespace App\Http\Controllers\Backend;

use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Http\Requests\JobSeekerUpdateRequest;
use App\Models\JobSeeker;
use App\Models\Skill;
use App\Services\JobSeekerManageService;
use Exception;
use Illuminate\Http\Request;

class JobSeekerManageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $jobSeekers = JobSeeker::with('skills')->simplePaginate(10);
        return view('backend.pages.jobSeeker.index', compact('jobSeekers'));
    }

    public function create()
    {
        $skills = Skill::where('is_active', Constants::ISACTIVE)->get();
        return view('backend.pages.jobSeeker.create', compact('skills'));
    }

    public function store(JobSeekerUpdateRequest $request, JobSeekerManageService $jobSeekerManageService)
    {
        try{
            $jobSeekerManageService->store($request);
            $this->setSuccessMessage('Job Seeker has been created');
            return redirect()->route('admin.jobSeeker.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function edit(JobSeekerManageService $jobSeekerManageService , JobSeeker $jobSeeker)
    {
        $user = $jobSeekerManageService->edit($jobSeeker);
        $skills = Skill::with('jobSeekers')->where('is_active', Constants::ISACTIVE)->get();
        
        // Extract skill IDs of the job seeker
        $jobSeekerSkills = $jobSeeker->skills->pluck('id')->toArray();
        return view('backend.pages.jobSeeker.edit', compact('user', 'skills', 'jobSeekerSkills'));
    }

    public function update(JobSeekerUpdateRequest $request, JobSeekerManageService $jobSeekerManageService, JobSeeker $jobSeeker)
    {
        try{
            $jobSeekerManageService->update($request, $jobSeeker);
            $this->setSuccessMessage('Job Seeker has been updated');
            return redirect()->route('admin.jobSeeker.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function active(JobSeekerManageService $jobSeekerManageService, JobSeeker $jobSeeker)
    {
        $jobSeeker = $jobSeekerManageService->active($jobSeeker);
        $this->setSuccessMessage('Job Seeker has been inactivated');
        return redirect()->route('admin.jobSeeker.index');
    }

    public function inactive(JobSeekerManageService $jobSeekerManageService, JobSeeker $jobSeeker)
    {
        $jobSeeker = $jobSeekerManageService->inactive($jobSeeker);
        $this->setSuccessMessage('Job Seeker has been activated');
        return redirect()->route('admin.jobSeeker.index');
    }

    public function destroy(JobSeekerManageService $jobSeekerManageService, JobSeeker $jobSeeker)
    {
        $jobSeeker = $jobSeekerManageService->destroy($jobSeeker);
        $this->setSuccessMessage('Job Seeker has been deleted');
        return redirect()->route('admin.jobSeeker.index');
    }
}
