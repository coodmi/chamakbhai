<?php

namespace App\Http\Controllers\Backend;

use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Http\Requests\CourseStoreRequest;
use App\Http\Requests\CourseUpdateRequest;
use App\Models\Course;
use App\Models\Faq;
use App\Models\Lesson;
use App\Models\CourseReview;
use App\Models\Trainer;
use App\Services\CourseService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CourseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index(){
        $courses = Course::with('trainers', 'support_trainers')->get();
        return view('backend.pages.course.index', compact('courses'));
    }

    public function create(){
        $trainers = Trainer::where('is_active', Constants::ISACTIVE)->where('trainer_type', Constants::TRAINER)->get();
        $support_trainers = Trainer::where('is_active', Constants::ISACTIVE)->where('trainer_type', Constants::SUPPORT_TRAINER)->get();
        $categories = \App\Models\Category::where('is_active', true)->orderBy('name')->get();
        return view('backend.pages.course.create', compact('trainers', 'support_trainers', 'categories'));
    }

    public function store(CourseStoreRequest $request, CourseService $courseService)
    {
        try{
            $data = $request->all();
            $courseService->store($data, $request);
            $this->setSuccessMessage('Course has been created');
            return redirect()->route('admin.course.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            Log::error($exception->getMessage());
            return redirect()->back();
        }
    }

    public function show(Course $course)
    {
        return view('backend.pages.course.show', compact('course'));
    }

    public function edit(Course $course)
    {
        $trainers = Trainer::where('is_active', Constants::ISACTIVE)->where('trainer_type', Constants::TRAINER)->get();
        $support_trainers = Trainer::where('is_active', Constants::ISACTIVE)->where('trainer_type', Constants::SUPPORT_TRAINER)->get();
        $categories = \App\Models\Category::where('is_active', true)->orderBy('name')->get();
        return view('backend.pages.course.edit', compact('course', 'trainers', 'support_trainers', 'categories'));
    }

    public function update(CourseUpdateRequest $request, CourseService $courseService, Course $course)
    {
        try{
            $courseService->update($course, $request);
            $this->setSuccessMessage('Course has been updated successfully.');
            return redirect()->route('admin.course.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function active(CourseService $services, Course $course){
        $course = $services->active($course);
        $this->setSuccessMessage('course has been inactivated.');
        return redirect()->back();
    }

    public function inactive(CourseService $services, course $course){
        $course = $services->inactive($course);
        $this->setSuccessMessage('course has been activated.');
        return redirect()->back();
    }

    public function destroy(CourseService $courseService, Course $course)
    {
        try{
            $course = $courseService->destroy($course);
            $this->setSuccessMessage('Course has been deleted');
            return redirect()->route('admin.course.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }


    //FAQ

    public function faqCreate()
    {
        $courses = Course::select('id', 'title')->orderBy('id', 'desc')->get();
        return view('backend.pages.course.faq-create', compact('courses'));
    }

    public function faqList()
    {
        $faqs = Faq::with('course')->orderBy('id', 'desc')->get();
        return view('backend.pages.course.faq-list', compact('faqs'));
    }

    public function faqEdit($id)
    {
        $faq = Faq::findOrFail($id);
        return view('backend.pages.course.faq-edit', compact('faq'));
    }

    public function faqStore(Request $request)
    {
        $this->validate($request, [
            'course_id' => 'integer|required',
            'question' => 'required',
            'answer' => 'required',
        ]);

        Faq::create([
            'course_id' => $request->course_id,
            'question' => $request->question,
            'answer' => $request->answer,
        ]);
        $this->setSuccessMessage('FAQ has been created');
        return redirect()->back();
    }

    public function faqUpdate($id, Request $request)
    {
        $this->validate($request, [
            'course_id' => 'integer|required',
            'question' => 'required',
            'answer' => 'required',
        ]);

        $faq = Faq::findOrFail($id);

        $faq->update([
            'course_id' => $request->course_id,
            'question' => $request->question,
            'answer' => $request->answer,
        ]);
        $this->setSuccessMessage('Faq has been updated');
        return redirect()->back();
    }

    public function faqDestroy($id, Request $request)
    {
        $faq = Faq::findOrFail($id);
        $faq->delete();
        $this->setSuccessMessage('Faq has been deleted');
        return redirect()->back();
    }
    
    
    public function course_review_list()
    {
        $courseReviews = CourseReview::get();
        return view('backend.pages.course.review-list', compact('courseReviews'));
    }
    
    
    public function course_review_create()
    {
        $courses = Course::select('id', 'title')->orderBy('id', 'desc')->get();
        return view('backend.pages.course.review', compact('courses'));
    }
    
    public function course_review_edit($id)
    {
        $courseReview = CourseReview::find($id);
        return view('backend.pages.course.review-edit', compact('courseReview'));
    }
    
    public function course_review_store(Request $request)
    {
        $this->validate($request, [
            'course_id' => 'integer|required',
            'url' => 'required',
        ]);
        
        CourseReview::create([
            'course_id' => $request->course_id,
            'url' => $request->url,
        ]);
        
        $this->setSuccessMessage('Course Review created');
        return redirect()->back();
    }
    
    
    public function course_review_update(Request $request, $id)
    {
        $this->validate($request, [
            'course_id' => 'integer|required',
            'url' => 'required',
        ]);
        
        $courseReview = CourseReview::find($id);
        
        $courseReview->update([
            'course_id' => $request->course_id,
            'url' => $request->url,
        ]);
        
        $this->setSuccessMessage('Course Review updated');
        return redirect()->back();
    }
    
    
    public function course_review_delete($id)
    {
        $courseReview = CourseReview::find($id);
        $courseReview->delete();
        $this->setSuccessMessage('Course Review deleted');
        return redirect()->back();
    }
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
}
