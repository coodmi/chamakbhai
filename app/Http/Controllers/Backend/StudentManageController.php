<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentUpdateRequest;
use App\Models\Student;
use App\Services\StudentManageService;
use Exception;
use Illuminate\Http\Request;

class StudentManageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $students = Student::with('studentCourse')->orderBy('id', 'desc')->get();
        return view('backend.pages.student.index', compact('students'));
    }

    public function edit(StudentManageService $studentManageService , Student $student)
    {
        $user = $studentManageService->edit($student);
        return view('backend.pages.student.edit', compact('user'));
    }

    public function update(StudentUpdateRequest $request, StudentManageService $studentManageService, Student $student)
    {
        try{
            $studentManageService->update($request, $student);
            $this->setSuccessMessage('Student has been updated');
            return redirect()->route('admin.student.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function active(StudentManageService $studentManageService, Student $student)
    {
        $student = $studentManageService->active($student);
        $this->setSuccessMessage('Student has been inactivated');
        return redirect()->route('admin.student.index');
    }

    public function inactive(StudentManageService $studentManageService, Student $student)
    {
        $student = $studentManageService->inactive($student);
        $this->setSuccessMessage('Student has been activated');
        return redirect()->route('admin.student.index');
    }

    public function destroy(StudentManageService $studentManageService, Student $student)
    {
        $student = $studentManageService->destroy($student);
        $this->setSuccessMessage('Student has been deleted');
        return redirect()->route('admin.student.index');
    }
}
