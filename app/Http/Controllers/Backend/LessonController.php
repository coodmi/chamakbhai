<?php

namespace App\Http\Controllers\Backend;

use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Http\Requests\LessonStoreRequest;
use App\Http\Requests\LessonUpdateRequest;
use App\Models\Course;
use App\Models\LessionTopic;
use App\Models\Lesson;
use App\Services\LessonService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LessonController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index(Course $course, Request $request){
        $query = Lesson::with('topics')->orderBy('created_at', 'desc');
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        $lessons = $query->paginate(20);
        $courses = Course::orderBy('id', 'desc')->get();
        return view('backend.pages.course.lesson.index', compact('course', 'lessons', 'courses'));
    }

    public function create(Course $course){
        $courses = $course::where('is_active', Constants::ISACTIVE)->get();
        $modules = collect(); // Empty collection for when no course is selected
        return view('backend.pages.course.lesson.create', compact('courses', 'modules'));
    }

    public function edit(Course $course, Lesson $lesson){
        $courses = $course::get();
        $modules = $lesson->course->modules()->active()->ordered()->get();
        return view('backend.pages.course.lesson.edit', compact('courses', 'lesson', 'modules'));
    }

    public function store(LessonStoreRequest $request, LessonService $Services)
    {
        try{
            $data = $request->all();
            $Services->store($data, $request);
            $this->setSuccessMessage('Lesson has been created');
            $course = $request->course_id;
            $slug = $request->course_slug;
            return redirect()->route('admin.lesson.index', ['course' => $course, 'slug' => $slug]);
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            Log::error($exception->getMessage());
            return redirect()->back();
        }
    }

    public function show(Lesson $lesson)
    {
        return view('backend.pages.course.lesson.show', compact('lesson'));
    }


    public function update(LessonUpdateRequest $request, LessonService $services, Lesson $lesson)
    {
        try{
            $services->update($lesson, $request);
            $this->setSuccessMessage('Lessons has been updated');
            $course = $request->course_id;
            $slug = $request->course_slug;
            return redirect()->route('admin.lesson.index', ['course' => $course, 'slug' => $slug]);
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function active(LessonService $services, Lesson $lesson){
        $lesson = $services->active($lesson);
        $this->setSuccessMessage('Lesson has been inactivated.');
        return redirect()->back();
    }

    public function inactive(LessonService $services, Lesson $lesson){
        $lesson = $services->inactive($lesson);
        $this->setSuccessMessage('Lesson has been activated.');
        return redirect()->back();
    }

    public function destroy(LessonService $services, Lesson $lesson)
    {
        try{
            $lesson = $services->destroy($lesson);
            $this->setSuccessMessage('Lesson has been deleted');
            return redirect()->route('admin.lesson.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }


    //lesson topic name
    public function topicIndex()
    {
        $lessonTopics = LessionTopic::orderBy('id', 'desc')->get();
        return view('backend.pages.course.lesson.topic-index', compact('lessonTopics'));
    }

    public function topic_edit($id)
    {
        $lessionTopic = LessionTopic::findOrFail($id);
        return view('backend.pages.course.lesson.topic-edit', compact('lessionTopic'));
    }

    public function topic_update(Request $request, $id)
    {
        $lessionTopic = LessionTopic::findOrFail($id);
        $lessionTopic->update([
            'topic_name' => $request->topic_name
        ]);
        $this->setSuccessMessage('Topic has been updated');
        return redirect()->route('admin.lesson.topic.index');
    }

    public function topic_destroy($id)
    {
        $lessionTopic = LessionTopic::findOrFail($id);
        $lessionTopic->delete();
        $this->setSuccessMessage('Topic has been deleted');
        return redirect()->route('admin.lesson.topic.index');
    }

    /**
     * Get modules for a specific course (AJAX endpoint)
     */
    public function getModulesForCourse(Course $course)
    {
        try {
            Log::info('getModulesForCourse called', ['course_id' => $course->id, 'course_title' => $course->title]);
            
            $modules = $course->modules()->active()->ordered()->get();
            
            Log::info('Modules found', [
                'count' => $modules->count(), 
                'modules' => $modules->toArray()
            ]);
            
            // Transform the data to match what the frontend expects
            $moduleData = $modules->map(function ($module) {
                return [
                    'module_number' => $module->module_number,
                    'module_title' => $module->module_title,
                    'sort_order' => $module->sort_order,
                ];
            });
            
            return response()->json($moduleData);
            
        } catch (Exception $e) {
            Log::error('Error in getModulesForCourse', [
                'error' => $e->getMessage(), 
                'trace' => $e->getTraceAsString(),
                'course_id' => $course->id ?? null
            ]);
            return response()->json(['error' => 'Server error: ' . $e->getMessage()], 500);
        }
    }
}
