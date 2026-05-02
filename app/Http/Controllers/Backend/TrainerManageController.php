<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\TrainerUpdateRequest;
use App\Models\Trainer;
use App\Services\TrainerManageService;
use Exception;
use Illuminate\Http\Request;

class TrainerManageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $trainers = Trainer::simplePaginate(100);
        return view('backend.pages.trainer.index', compact('trainers'));
    }

    public function create()
    {
        return view('backend.pages.trainer.create');
    }

    public function store(TrainerUpdateRequest $request, TrainerManageService $trainerManageService)
    {
        try{
            $trainerManageService->store($request);
            $this->setSuccessMessage('Trainer has been created');
            return redirect()->route('admin.trainer.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function edit(TrainerManageService $trainerManageService , Trainer $trainer)
    {
        $user = $trainerManageService->edit($trainer);
        return view('backend.pages.trainer.edit', compact('user'));
    }

    public function update(TrainerUpdateRequest $request, TrainerManageService $trainerManageService, Trainer $trainer)
    {
        try{
            $trainerManageService->update($request, $trainer);
            $this->setSuccessMessage('Trainer has been updated');
            return redirect()->route('admin.trainer.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function active(TrainerManageService $trainerManageService, Trainer $trainer)
    {
        $trainer = $trainerManageService->active($trainer);
        $this->setSuccessMessage('Trainer has been inactivated');
        return redirect()->route('admin.trainer.index');
    }

    public function inactive(TrainerManageService $trainerManageService, Trainer $trainer)
    {
        $trainer = $trainerManageService->inactive($trainer);
        $this->setSuccessMessage('Trainer has been activated');
        return redirect()->route('admin.trainer.index');
    }

    public function destroy(TrainerManageService $trainerManageService, Trainer $trainer)
    {
        $trainer = $trainerManageService->destroy($trainer);
        $this->setSuccessMessage('Trainer has been deleted');
        return redirect()->route('admin.trainer.index');
    }
    
    public function verifyEmail(TrainerManageService $trainerManageService, Trainer $trainer)
    {
        $trainer = $trainerManageService->verify($trainer);
        $this->setSuccessMessage('Trainer has been verified');
        return redirect()->route('admin.trainer.index');
    }
}
