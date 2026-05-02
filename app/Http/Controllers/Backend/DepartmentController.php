<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\DepartmentStoreRequest;
use App\Http\Requests\DepartmentUpdateRequest;
use App\Models\Job\Department;
use App\Services\DepartmentService;
use Exception;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $departments = Department::simplePaginate(10);
        return view('backend.pages.department.index', compact('departments'));
    }

    public function create()
    {
        return view('backend.pages.department.add');
    }

    public function store(DepartmentStoreRequest $request, DepartmentService $departmentService)
    {
        try{
            $departmentService->store($request);
            $this->setSuccessMessage('Department has been created');
            return redirect()->route('admin.department.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }
    public function edit(DepartmentService $departmentService , Department $department)
    {
        $department = $departmentService->edit($department);
        return view('backend.pages.department.edit', compact('department'));
    }

    public function update(DepartmentUpdateRequest $request, DepartmentService $departmentService, Department $department)
    {
        try{
            $departmentService->update($request, $department);
            $this->setSuccessMessage('Department has been updated');
            return redirect()->route('admin.department.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function active(DepartmentService $departmentService, Department $department)
    {
        $department = $departmentService->active($department);
        $this->setSuccessMessage('Department has been inactivated');
        return redirect()->route('admin.department.index');
    }

    public function inactive(DepartmentService $departmentService, Department $department)
    {
        $department = $departmentService->inactive($department);
        $this->setSuccessMessage('Department has been activated');
        return redirect()->route('admin.department.index');
    }

    public function destroy(DepartmentService $departmentService, Department $department)
    {
        $department = $departmentService->destroy($department);
        $this->setSuccessMessage('Department has been deleted');
        return redirect()->route('admin.department.index');
    }
}
