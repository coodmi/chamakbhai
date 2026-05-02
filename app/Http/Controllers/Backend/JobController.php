<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\DreamJobRequest;
use App\Http\Requests\JobStoreRequest;
use App\Http\Requests\JobUpdateRequest;
use App\Models\DreamJob;
use App\Models\Job\Job;
use App\Models\Job\Salary;
use App\Models\Job\Department;
use App\Models\Job\CompanyType;
use App\Models\Job\RoleCategory;
use App\Services\JobService;
use Exception;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $jobs = Job::simplePaginate(10);
        return view('backend.pages.job.index', compact('jobs'));
    }

    public function create()
    {
        $salaries = Salary::where('is_active', 1)->get();
        $departments = Department::where('is_active', 1)->get();
        $companies = CompanyType::where('is_active', 1)->get();
        $roles = RoleCategory::where('is_active', 1)->get();
        return view('backend.pages.job.add', compact('salaries','departments','companies','roles'));
    }

    public function store(JobStoreRequest $request, JobService $jobService)
    {
        try{
            $jobService->store($request);
            $this->setSuccessMessage('Job has been created');
            return redirect()->route('admin.job.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }
    public function edit(JobService $jobService , Job $job)
    {
        $job = $jobService->edit($job);
        $salaries = Salary::where('is_active', 1)->get();
        $departments = Department::where('is_active', 1)->get();
        $companies = CompanyType::where('is_active', 1)->get();
        $roles = RoleCategory::where('is_active', 1)->get();
        return view('backend.pages.job.edit', compact('job','salaries','departments','companies','roles'));
    }

    public function update(JobUpdateRequest $request, JobService $jobService, Job $job)
    {
        try{
            $jobService->update($request, $job);
            $this->setSuccessMessage('Job has been updated');
            return redirect()->route('admin.job.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function active(JobService $jobService, Job $job)
    {
        $job = $jobService->active($job);
        $this->setSuccessMessage('Job has been inactivated');
        return redirect()->route('admin.job.index');
    }

    public function inactive(JobService $jobService, Job $job)
    {
        $job = $jobService->inactive($job);
        $this->setSuccessMessage('Job has been activated');
        return redirect()->route('admin.job.index');
    }

    public function destroy(JobService $jobService, Job $job)
    {
        $job = $jobService->destroy($job);
        $this->setSuccessMessage('Job has been deleted');
        return redirect()->route('admin.job.index');
    }


    //Dream job section
    public function dreamJobForm()
    {
        $dreamJob = DreamJob::first();
        return view('backend.pages.job.dream-job', compact('dreamJob'));
    }

    public function dreamJobStore(DreamJobRequest $request, JobService $jobService)
    {
        $job = $jobService->dreamJobStoreOrUpdate($request);
        $this->setSuccessMessage('Dream Job has been updated');
        return redirect()->back();
    }
}
