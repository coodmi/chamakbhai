<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\StudentCourses;
use Illuminate\Support\Facades\Auth;

class TutorsController extends Controller
{
    public function index(){
        $tutors = StudentCourses::where('student_id', Auth::guard('student')->id())
                                    ->with('course')->paginate(15);

        return view('backend.student.pages.tutor.index', compact('tutors'));
    }

    public function show($id){
        $tutor = Course::with('trainer')->findOrFail($id);

        return view('backend.student.pages.tutor.show', compact('tutor'));
    }
}
