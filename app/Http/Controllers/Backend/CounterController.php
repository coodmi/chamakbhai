<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Counter;
use App\Services\CounterService;
use App\Http\Requests\CounterStoreRequest;
use App\Http\Requests\CounterUpdateRequest;
use Exception;
use Illuminate\Http\Request;

class CounterController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $counters = Counter::paginate(10); // Change from simplePaginate() to paginate()
        return view('backend.pages.counter.index', compact('counters'));
    }

    public function create()
    {
        return view('backend.pages.counter.add');
    }

    public function store(CounterStoreRequest $request, CounterService $counterService)
    {
        try{
            $counterService->store($request);
            $this->setSuccessMessage('Counter has been created');
            return redirect()->route('admin.counter.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }
    public function edit(CounterService $counterService , Counter $counter)
    {
        $counter = $counterService->edit($counter);
        return view('backend.pages.counter.edit', compact('counter'));
    }

    public function update(CounterStoreRequest $request, CounterService $counterService, Counter $counter)
    {
        try{
            $counterService->update($request, $counter);
            $this->setSuccessMessage('Counter has been updated');
            return redirect()->route('admin.counter.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function active(CounterService $counterService, Counter $counter)
    {
        $counter = $counterService->active($counter);
        $this->setSuccessMessage('Counter been inactivated');
        return redirect()->route('admin.counter.index');
    }

    public function inactive(CounterService $counterService, Counter $counter)
    {
        $counter = $counterService->inactive($counter);
        $this->setSuccessMessage('Counter has been activated');
        return redirect()->route('admin.counter.index');
    }
    public function destroy(CounterService $counterService, Counter $counter)
    {
        $counter = $counterService->destroy($counter);
        $this->setSuccessMessage('Counter has been deleted');
        return redirect()->route('admin.counter.index');
    }
}
