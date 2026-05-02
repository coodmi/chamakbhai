<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Http\Requests\RecruiterJobStoreRequest;
use App\Models\Job\Assesment;
use App\Models\Job\CompanyType;
use App\Models\Job\Department;
use App\Models\Job\Job;
use App\Models\Job\RoleCategory;
use App\Models\Job\Salary;
use App\Services\RecruiterJobService;
use Illuminate\Http\Request;

class JobController extends Controller
{
    protected $recruiterJobService;

    public function __construct(RecruiterJobService $recruiterJobService)
    {
        $this->recruiterJobService = $recruiterJobService;
    }

    public function index(){
        $jobs = Job::where('user_id', Auth()->guard('recruiter')->id())->latest()->paginate(15);
        return view('backend.recruiter.job.index', compact('jobs'));
    }
    public function create(){
        $salaries = Salary::all();
        $deparments = Department::all();
        $companies = CompanyType::all();
        $roles = RoleCategory::all();
        return view('backend.recruiter.job.create', compact('salaries', 'deparments', 'companies', 'roles'));
    }

    public function store(RecruiterJobStoreRequest $request){
        $this->recruiterJobService->store($request);
        return redirect()->route('recruiter.job.index')->with('success', 'Job created successfully.');
    }

    public function show($id, $jobTitle){
        $job = Job::findOrFail($id);
        $assesments = Assesment::where('job_id', $id)->get();
        return view('backend.recruiter.job.show', compact('job', 'assesments'));
    }

    public function edit($id){
        $job = Job::findOrFail($id);
        $salaries = Salary::all();
        $deparments = Department::all();
        $companies = CompanyType::all();
        $roles = RoleCategory::all();
        $assesments = Assesment::where('job_id', $id)->get();
        return view('backend.recruiter.job.edit', compact('job', 'salaries', 'deparments', 'companies', 'roles', 'assesments'));
    }

    public function update(RecruiterJobStoreRequest $request, $id){
        $this->recruiterJobService->update($request, $id);
        return redirect()->route('recruiter.job.index')->with('success', 'Job updated successfully.');
    }

    public function destroy($id){
        Job::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'A job has been deleted.');
    }

    public function assesmentEdit($id){
        $assesment = Assesment::findOrFail($id);
        return view('backend.recruiter.job.assesment.edit', compact('assesment'));
    }

    public function assesmentUpdate(Request $request, $id){
        $assesment = Assesment::findOrFail($id);
        $assesment->update([
            'question' => $request->question,
            'answer' => $request->answer
        ]);
        return redirect()->route('recruiter.job.show',[$assesment->job->id, $assesment->job->title])->with('success', 'A assesment has been deleted.');
    }

    public function assesmentDestroy($id){
        Assesment::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'A assesment has been deleted.');
    }

    public function candidateIndex(){
        return view('backend.recruiter.candidate.index');
    }
    public function candidateShortlisted(){
        return view('backend.recruiter.candidate.shortlisted');
    }
}
