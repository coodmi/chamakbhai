<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseModule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;

class CourseModuleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of modules for a specific course.
     */
    public function index(Course $course)
    {
        $modules = $course->modules()->ordered()->get();
        return view('backend.pages.course.modules.index', compact('course', 'modules'));
    }

    /**
     * Show the form for creating a new module.
     */
    public function create(Course $course)
    {
        // Get the next module number
        $nextModuleNumber = $course->modules()->max('module_number') + 1;
        return view('backend.pages.course.modules.create', compact('course', 'nextModuleNumber'));
    }

    /**
     * Store a newly created module in storage.
     */
    public function store(Request $request, Course $course)
    {
        $validator = Validator::make($request->all(), [
            'module_number' => 'required|integer|min:1|unique:course_modules,module_number,NULL,id,course_id,' . $course->id,
            'module_title' => 'required|string|max:255',
            'module_description' => 'nullable|string',
            'is_active' => 'required|in:0,1',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            CourseModule::create([
                'course_id' => $course->id,
                'module_number' => $request->module_number,
                'module_title' => $request->module_title,
                'module_description' => $request->module_description,
                'is_active' => (bool) $request->is_active,
                'sort_order' => $request->sort_order ?? $request->module_number,
            ]);

            return redirect()->route('admin.course.modules.index', $course)
                ->with('success', 'Module created successfully.');
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Error creating module: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Show the form for editing the specified module.
     */
    public function edit(Course $course, CourseModule $module)
    {
        return view('backend.pages.course.modules.edit', compact('course', 'module'));
    }

    /**
     * Update the specified module in storage.
     */
    public function update(Request $request, Course $course, CourseModule $module)
    {
        $validator = Validator::make($request->all(), [
            'module_number' => 'required|integer|min:1|unique:course_modules,module_number,' . $module->id . ',id,course_id,' . $course->id,
            'module_title' => 'required|string|max:255',
            'module_description' => 'nullable|string',
            'is_active' => 'required|in:0,1',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $module->update([
                'module_number' => $request->module_number,
                'module_title' => $request->module_title,
                'module_description' => $request->module_description,
                'is_active' => (bool) $request->is_active,
                'sort_order' => $request->sort_order ?? $request->module_number,
            ]);

            return redirect()->route('admin.course.modules.index', $course)
                ->with('success', 'Module updated successfully.');
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating module: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified module from storage.
     */
    public function destroy(Course $course, CourseModule $module)
    {
        try {
            // Check if there are lessons associated with this module
            $lessonsCount = $course->lessons()->where('module_number', $module->module_number)->count();
            
            if ($lessonsCount > 0) {
                return redirect()->back()
                    ->with('error', "Cannot delete module. There are {$lessonsCount} lessons associated with this module.");
            }

            $module->delete();

            return redirect()->route('admin.course.modules.index', $course)
                ->with('success', 'Module deleted successfully.');
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Error deleting module: ' . $e->getMessage());
        }
    }

    /**
     * Toggle module active status.
     */
    public function toggleStatus(Course $course, CourseModule $module)
    {
        try {
            $module->update(['is_active' => !$module->is_active]);
            
            $status = $module->is_active ? 'activated' : 'deactivated';
            return redirect()->back()
                ->with('success', "Module {$status} successfully.");
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating module status: ' . $e->getMessage());
        }
    }
}
