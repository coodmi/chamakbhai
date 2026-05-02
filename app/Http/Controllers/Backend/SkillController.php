<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\SkillStoreRequest;
use App\Http\Requests\SkillUpdateRequest;
use App\Models\Skill;
use App\Services\SkillService;
use Exception;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $skills = Skill::simplePaginate(10);
        return view('backend.pages.skill.index', compact('skills'));
    }

    public function create()
    {
        return view('backend.pages.skill.add');
    }

    public function store(SkillStoreRequest $request, SkillService $skillService)
    {
        try{
            $skillService->store($request);
            $this->setSuccessMessage('Skill has been created');
            return redirect()->route('admin.skill.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }
    public function edit(SkillService $skillService , Skill $skill)
    {
        $skill = $skillService->edit($skill);
        return view('backend.pages.skill.edit', compact('skill'));
    }

    public function update(SkillUpdateRequest $request, SkillService $skillService, Skill $skill)
    {
        try{
            $skillService->update($request, $skill);
            $this->setSuccessMessage('Skill has been updated');
            return redirect()->route('admin.skill.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function active(SkillService $skillService, Skill $skill)
    {
        $skill = $skillService->active($skill);
        $this->setSuccessMessage('Skill has been inactivated');
        return redirect()->route('admin.skill.index');
    }

    public function inactive(SkillService $skillService, Skill $skill)
    {
        $skill = $skillService->inactive($skill);
        $this->setSuccessMessage('Skill has been activated');
        return redirect()->route('admin.skill.index');
    }

    public function destroy(SkillService $skillService, Skill $skill)
    {
        $skill = $skillService->destroy($skill);
        $this->setSuccessMessage('Skill has been deleted');
        return redirect()->route('admin.skill.index');
    }
}
