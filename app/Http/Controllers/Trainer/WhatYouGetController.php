<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\WhatYouGetCourse;


class WhatYouGetController extends Controller
{
    public function index()
    {
        $courses = Course::whereHas('whatYouGetCourses')->get();

        return view('frontend.userPanel.trainer.course.whatYouGet.index', compact('courses'));
    }
    public function create()
    {
        $courses = Course::where('is_active',1)->get();
        return view('frontend.userPanel.trainer.course.whatYouGet.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'line1' => 'nullable|string|max:255',
            'line2' => 'nullable|string|max:255',
            'line3' => 'nullable|string|max:255',
            'line4' => 'nullable|string|max:255',
            'line5' => 'nullable|string|max:255',
            'line6' => 'nullable|string|max:255',
        ]);

        WhatYouGetCourse::updateOrCreate(
            ['course_id' => $request->course_id],
            $request->only(['line1', 'line2', 'line3', 'line4', 'line5', 'line6'])
        );

        return redirect()->route('trainer.courses.whatYouGet.index')->with('success', 'What You Get updated successfully!');
    }

    public function edit($courseId)
    {
        $whatYouGet = WhatYouGetCourse::where('course_id', $courseId)->first();
        $courses = Course::where('is_active', 1)->get();
        return view('frontend.userPanel.trainer.course.whatYouGet.edit', compact('whatYouGet', 'courses'));
    }

    public function update(Request $request, $courseId)
    {
        $request->validate([
            'line1' => 'nullable|string|max:255',
            'line2' => 'nullable|string|max:255',
            'line3' => 'nullable|string|max:255',
            'line4' => 'nullable|string|max:255',
            'line5' => 'nullable|string|max:255',
            'line6' => 'nullable|string|max:255',
        ]);

        $whatYouGet = WhatYouGetCourse::where('course_id', $courseId)->first();
        if (!$whatYouGet) {
            return redirect()->route('trainer.courses.whatYouGet.index')->with('error', 'What You Get entry not found.');
        }

        $whatYouGet->update($request->only(['line1', 'line2', 'line3', 'line4', 'line5', 'line6']));

        return redirect()->route('trainer.courses.whatYouGet.index')->with('success', 'What You Get updated successfully!');
    }

    public function show(Course $course)
    {
        $whatYouGets = WhatYouGetCourse::where('course_id',$course->id)->get();

        return view('frontend.userPanel.trainer.course.whatYouGet.show', compact('course', 'whatYouGets'));
    }

    public function destroy($courseId)
    {
        $whatYouGet = WhatYouGetCourse::where('course_id', $courseId)->first();
        if ($whatYouGet) {
            $whatYouGet->delete();
            return redirect()->route('trainer.courses.whatYouGet.index')->with('success', 'What You Get deleted successfully!');
        }

        return redirect()->route('trainer.courses.whatYouGet.index')->with('error', 'What You Get entry not found.');
    }
}
