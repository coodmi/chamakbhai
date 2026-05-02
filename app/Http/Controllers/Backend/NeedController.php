<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\NeedStoreRequest;
use App\Http\Requests\NeedUpdateRequest;
use App\Models\Need;
use App\Services\NeedService;
use Exception;
use Illuminate\Http\Request;

class NeedController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $needs = Need::simplePaginate(10);
        return view('backend.pages.need.index', compact('needs'));
    }

    public function create()
    {
        return view('backend.pages.need.add');
    }

    public function store(NeedStoreRequest $request, NeedService $needService)
    {
        try{
            $needService->store($request);
            $this->setSuccessMessage('Need something for you has been created');
            return redirect()->route('admin.need.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }
    public function edit(NeedService $needService , Need $need)
    {
        $need = $needService->edit($need);
        return view('backend.pages.need.edit', compact('need'));
    }

    public function update(NeedUpdateRequest $request, NeedService $needService, Need $need)
    {
        try{
            $needService->update($request, $need);
            $this->setSuccessMessage('Need something for you has been updated');
            return redirect()->route('admin.need.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function active(NeedService $needService, Need $need)
    {
        $need = $needService->active($need);
        $this->setSuccessMessage('Need something fot you has been inactivated');
        return redirect()->route('admin.need.index');
    }

    public function inactive(NeedService $needService, Need $need)
    {
        $need = $needService->inactive($need);
        $this->setSuccessMessage('Need something for you has been activated');
        return redirect()->route('admin.need.index');
    }

    public function destroy(NeedService $needService, Need $need)
    {
        $need = $needService->destroy($need);
        $this->setSuccessMessage('Need something for you has been deleted');
        return redirect()->route('admin.need.index');
    }

}
