<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Review;
use App\Models\Student;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with('student', 'course')->orderBy('id', 'desc')->paginate(12);
        return view('backend.pages.review.index', compact('reviews'));
    }

    public function create()
    {
        $students = Student::orderBy('id', 'desc')->get();
        $courses = Course::orderBy('id', 'desc')->get();
        return view('backend.pages.review.add', compact('students', 'courses'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'user_id' => 'required|integer',
            'course_id' => 'required|integer',
            'description' => 'required',
            'rating' => 'required',
            'url' => 'required',
        ]);

        Review::create([
            'user_id' => $request->user_id,
            'course_id' => $request->course_id,
            'description' => $request->description,
            'rating' => $request->rating,
            'url' => $request->url,
        ]);
        
        $this->setSuccessMessage('Review has been created');
        return redirect()->back();
    }

    public function edit(Review $review)
    {
        $students = Student::orderBy('id', 'desc')->get();
        $courses = Course::orderBy('id', 'desc')->get();
        return view('backend.pages.review.edit', compact('students', 'courses', 'review'));
    }

    public function update(Request $request, Review $review)
    {
        $this->validate($request, [
            'user_id' => 'required|integer',
            'course_id' => 'required|integer',
            'description' => 'required',
            'rating' => 'required',
            'url' => 'required',
        ]);

        $review->update([
            'user_id' => $request->user_id,
            'course_id' => $request->course_id,
            'description' => $request->description,
            'rating' => $request->rating,
            'url' => $request->url,
        ]);

        $this->setSuccessMessage('Review has been updated');
        return redirect()->back();
    }

    public function destroy(Review $review)
    {
        $review->delete();
        $this->setSuccessMessage('Review has been deleted');
        return redirect()->back();
    }
}
