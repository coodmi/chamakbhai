<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\SolutionStoreRequest;
use App\Http\Requests\SolutionUpdateRequest;
use App\Models\Solution;
use App\Services\SolutionService;
use Exception;
use Illuminate\Http\Request;

class SolutionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $solutions = Solution::simplePaginate(10);
        return view('backend.pages.solutions.index', compact('solutions'));
    }

    public function create()
    {
        return view('backend.pages.solutions.add');
    }

    public function store(SolutionStoreRequest $request, SolutionService $solutionService)
    {
        try{
            $solutionService->store($request);
            $this->setSuccessMessage('Solution has been created');
            return redirect()->route('admin.solution.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function update(SolutionUpdateRequest $request, SolutionService $solutionService, $id)
    {
        try{
            $solution = Solution::findOrFail($id);
            $solutionService->update($request, $solution);
            $this->setSuccessMessage('Solution has been updated');
            return redirect()->route('admin.solution.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function edit(SolutionService $solutionService, Solution $solution)
    {
        $solution = $solutionService->edit($solution);
        return view('backend.pages.solutions.edit', compact('solution'));
    }

    public function active(SolutionService $solutionService, Solution $solution)
    {
        $solution = $solutionService->active($solution);
        $this->setSuccessMessage('Solution has been inactivated');
        return redirect()->route('admin.solution.index');
    }

    public function inactive(SolutionService $solutionService, Solution $solution)
    {
        $solution = $solutionService->inactive($solution);
        $this->setSuccessMessage('Solution has been activated');
        return redirect()->route('admin.solution.index');
    }

    public function destroy(SolutionService $solutionService, Solution $solution)
    {
        $solution = $solutionService->destroy($solution);
        $this->setSuccessMessage('Solution has been deleted');
        return redirect()->route('admin.solution.index');
    }
}
