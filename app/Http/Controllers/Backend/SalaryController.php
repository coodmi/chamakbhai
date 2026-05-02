<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Salary;
use App\Services\SalaryService;
use App\Http\Requests\SalaryStoreRequest;
use App\Http\Requests\SalaryUpdateRequest;
use Exception;
use Illuminate\Http\Request;

class SalaryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $salaries = Salary::simplePaginate(10);
        return view('backend.pages.salary.index', compact('salaries'));
    }

    public function create()
    {
        return view('backend.pages.salary.add');
    }

    public function store(SalaryStoreRequest $request, SalaryService $salaryService)
    {
        try{
            $salaryService->store($request);
            $this->setSuccessMessage('Salary has been created');
            return redirect()->route('admin.salary.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function edit(SalaryService $salaryService , Salary $salary)
    {
        $salary = $salaryService->edit($salary);
        $parts = explode(' ', $salary->salary_range);
        $from = $parts[0] ?? '';
        $to = $parts[2] ?? '';
        $frequency = $parts[3] ?? '';
        return view('backend.pages.salary.edit', compact('salary', 'from', 'to', 'frequency'));
    }

    public function update(SalaryStoreRequest $request, SalaryService $salaryService, Salary $salary)
    {
        try{
            $salaryService->update($request, $salary);
            $this->setSuccessMessage('Salary has been updated');
            return redirect()->route('admin.salary.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function active(SalaryService $salaryService, Salary $salary)
    {
        $salary = $salaryService->active($salary);
        $this->setSuccessMessage('Salary been inactivated');
        return redirect()->route('admin.salary.index');
    }

    public function inactive(SalaryService $salaryService, Salary $salary)
    {
        $salary = $salaryService->inactive($salary);
        $this->setSuccessMessage('Salary has been activated');
        return redirect()->route('admin.salary.index');
    }
    public function destroy(SalaryService $salaryService, Salary $salary)
    {
        $salary = $salaryService->destroy($salary);
        $this->setSuccessMessage('Salary has been deleted');
        return redirect()->route('admin.salary.index');
    }
}
