<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CompanyTypeStoreRequest;
use App\Http\Requests\CompanyTypeUpdateRequest;
use App\Models\Job\CompanyType;
use App\Services\CompanyTypeService;
use Exception;
use Illuminate\Http\Request;

class CompanyTypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $companyTypes = CompanyType::simplePaginate(10);
        return view('backend.pages.companyType.index', compact('companyTypes'));
    }

    public function create()
    {
        return view('backend.pages.companyType.add');
    }

    public function store(CompanyTypeStoreRequest $request, CompanyTypeService $companyTypeService)
    {
        try{
            $companyTypeService->store($request);
            $this->setSuccessMessage('Company Type has been created');
            return redirect()->route('admin.companyType.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }
    public function edit(CompanyTypeService $companyTypeService , CompanyType $companyType)
    {
        $companyType = $companyTypeService->edit($companyType);
        return view('backend.pages.companyType.edit', compact('companyType'));
    }

    public function update(CompanyTypeUpdateRequest $request, CompanyTypeService $companyTypeService, CompanyType $companyType)
    {
        try{
            $companyTypeService->update($request, $companyType);
            $this->setSuccessMessage('Company Type has been updated');
            return redirect()->route('admin.companyType.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function active(CompanyTypeService $companyTypeService, CompanyType $companyType)
    {
        $companyType = $companyTypeService->active($companyType);
        $this->setSuccessMessage('Company Type has been inactivated');
        return redirect()->route('admin.companyType.index');
    }

    public function inactive(CompanyTypeService $companyTypeService, CompanyType $companyType)
    {
        $companyType = $companyTypeService->inactive($companyType);
        $this->setSuccessMessage('Company Type has been activated');
        return redirect()->route('admin.companyType.index');
    }

    public function destroy(CompanyTypeService $companyTypeService, CompanyType $companyType)
    {
        $companyType = $companyTypeService->destroy($companyType);
        $this->setSuccessMessage('Company Type has been deleted');
        return redirect()->route('admin.companyType.index');
    }
}
