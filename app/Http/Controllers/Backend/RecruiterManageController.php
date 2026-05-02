<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\RecruiterUpdateRequest;
use App\Models\Recruiter;
use App\Services\RecruiterManageService;
use Exception;
use Illuminate\Http\Request;

class RecruiterManageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $recruiters = Recruiter::simplePaginate(10);
        return view('backend.pages.recruiter.index', compact('recruiters'));
    }

    public function edit(RecruiterManageService $recruiterManageService , Recruiter $recruiter)
    {
        $user = $recruiterManageService->edit($recruiter);
        return view('backend.pages.recruiter.edit', compact('user'));
    }

    public function update(RecruiterUpdateRequest $request, RecruiterManageService $recruiterManageService, Recruiter $recruiter)
    {
        try{
            $recruiterManageService->update($request, $recruiter);
            $this->setSuccessMessage('Recruiter has been updated');
            return redirect()->route('admin.recruiter.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function active(RecruiterManageService $recruiterManageService, Recruiter $recruiter)
    {
        $recruiter = $recruiterManageService->active($recruiter);
        $this->setSuccessMessage('Recruiter has been inactivated');
        return redirect()->route('admin.recruiter.index');
    }

    public function inactive(RecruiterManageService $recruiterManageService, Recruiter $recruiter)
    {
        $recruiter = $recruiterManageService->inactive($recruiter);
        $this->setSuccessMessage('Recruiter has been activated');
        return redirect()->route('admin.recruiter.index');
    }

    public function destroy(RecruiterManageService $recruiterManageService, Recruiter $recruiter)
    {
        $recruiter = $recruiterManageService->destroy($recruiter);
        $this->setSuccessMessage('Recruiter has been deleted');
        return redirect()->route('admin.recruiter.index');
    }
}
