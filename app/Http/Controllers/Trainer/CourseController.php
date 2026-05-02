<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Http\Requests\TrainerCourseStoreRequest;
use App\Http\Requests\TrainerCourseUpdateRequest;
use App\Models\Course;
use App\Models\Trainer;
use App\Services\TrainerCourseService;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(){
        $courses = Course::where('trainer_id', Auth::user()->id)->paginate(10);
        $trainer = Trainer::find(Auth::user()->id);
        return view('frontend.userPanel.trainer.course.index', compact('courses','trainer'));
    }

    public function create(){
        $trainer = Trainer::find(Auth::user()->id);
        return view('frontend.userPanel.trainer.course.create', compact('trainer'));
    }

    public function store(TrainerCourseStoreRequest $request, TrainerCourseService $trainerCourseService)
    {
        try{
            $data = $request->all();
            $trainerCourseService->store($data, $request);
            $this->setSuccessMessage('Course has been created');
            return redirect()->route('trainer.course.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    // public function show(Course $course)
    // {
    //     return view('backend.pages.course.show', compact('course'));
    // }

    public function edit(Course $course)
    {
        $trainer = Trainer::find(Auth::user()->id);
        return view('frontend.userPanel.trainer.course.edit', compact('course','trainer'));
    }

    public function update(TrainerCourseUpdateRequest $request, TrainerCourseService $trainerCourseService, Course $course)
    {
        try{
            $data = $request->all();
            $trainerCourseService->update($course, $data);
            // $this->setSuccessMessage('Courses has been updated');
            return redirect()->back()->with('success', 'Courses has been updated');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function active(TrainerCourseService $trainerCourseService, Course $course){
        $course = $trainerCourseService->active($course);
        $this->setSuccessMessage('course has been Activated.');
        return redirect()->back();
    }

    public function inactive(TrainerCourseService $trainerCourseService, course $course){
        $course = $trainerCourseService->inactive($course);
        $this->setSuccessMessage('course has been inactivated.');
        return redirect()->back();
    }

    public function destroy(TrainerCourseService $trainerCourseService, Course $course)
    {
        try{
            $course = $trainerCourseService->destroy($course);
            $this->setSuccessMessage('Course has been deleted');
            return redirect()->route('trainer.course.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }
}
