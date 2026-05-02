<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\RoleCategoryStoreRequest;
use App\Http\Requests\RoleCategoryUpdateRequest;
use App\Models\Job\RoleCategory;
use App\Services\RoleCategoryService;
use Exception;
use Illuminate\Http\Request;

class RoleCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $roles = RoleCategory::simplePaginate(10);
        return view('backend.pages.role.index', compact('roles'));
    }

    public function create()
    {
        return view('backend.pages.role.add');
    }

    public function store(RoleCategoryStoreRequest $request, RoleCategoryService $roleService)
    {
        try{
            $roleService->store($request);
            $this->setSuccessMessage('Role Category has been created');
            return redirect()->route('admin.role.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }
    public function edit(RoleCategoryService $roleService , RoleCategory $role)
    {
        $role = $roleService->edit($role);
        return view('backend.pages.role.edit', compact('role'));
    }

    public function update(RoleCategoryUpdateRequest $request, RoleCategoryService $roleService, RoleCategory $role)
    {
        try{
            $roleService->update($request, $role);
            $this->setSuccessMessage('Role Category has been updated');
            return redirect()->route('admin.role.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function active(RoleCategoryService $roleService, RoleCategory $role)
    {
        $role = $roleService->active($role);
        $this->setSuccessMessage('Role Category has been inactivated');
        return redirect()->route('admin.role.index');
    }

    public function inactive(RoleCategoryService $roleService, RoleCategory $role)
    {
        $role = $roleService->inactive($role);
        $this->setSuccessMessage('Role Category has been activated');
        return redirect()->route('admin.role.index');
    }

    public function destroy(RoleCategoryService $roleService, RoleCategory $role)
    {
        $role = $roleService->destroy($role);
        $this->setSuccessMessage('Role Category has been deleted');
        return redirect()->route('admin.role.index');
    }
}
