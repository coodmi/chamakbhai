<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\CourseModule;
use App\Models\Course;
use App\Models\CourseTrainer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class ModuleController extends Controller
{
    public function index()
    {
        $trainerId = Auth::guard('trainer')->user()->id;

        // Get trainer's courses
        $courseIds = CourseTrainer::where('trainer_id', $trainerId)->pluck('course_id');

        // Get modules for trainer's courses
        $modules = CourseModule::whereIn('course_id', $courseIds)
            ->with('course')
            ->orderBy('course_id')
            ->orderBy('sort_order')
            ->paginate(15);

        return view('frontend.userPanel.trainer.modules.index', compact('modules'));
    }

    public function create()
    {
        $trainerId = Auth::guard('trainer')->user()->id;

        // Get trainer's courses
        $courseIds = CourseTrainer::where('trainer_id', $trainerId)->pluck('course_id');
        $courses = Course::whereIn('id', $courseIds)->get();

        return view('frontend.userPanel.trainer.modules.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $trainerId = Auth::guard('trainer')->user()->id;

        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'module_title' => 'required|string|max:255',
            'module_description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:1',
        ]);

        // Verify trainer owns this course
        $courseTrainer = CourseTrainer::where('trainer_id', $trainerId)
            ->where('course_id', $request->course_id)
            ->first();

        if (!$courseTrainer) {
            return redirect()->back()
                ->with('error', 'You do not have permission to add modules to this course.');
        }

        try {
            // If no sort_order specified, set it to the next available order
            if (!$request->sort_order) {
                $maxOrder = CourseModule::where('course_id', $request->course_id)->max('sort_order') ?? 0;
                $request->merge(['sort_order' => $maxOrder + 1]);
            }

            CourseModule::create([
                'course_id' => $request->course_id,
                'module_number' => $request->sort_order, // Use sort_order as module_number
                'module_title' => $request->module_title,
                'module_description' => $request->module_description,
                'sort_order' => $request->sort_order,
            ]);

            return redirect()->route('trainer.modules.index')
                ->with('success', 'Module created successfully.');

        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Error creating module: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit(CourseModule $module)
    {
        $trainerId = Auth::guard('trainer')->user()->id;

        // Verify trainer owns this course
        $courseTrainer = CourseTrainer::where('trainer_id', $trainerId)
            ->where('course_id', $module->course_id)
            ->first();

        if (!$courseTrainer) {
            return redirect()->route('trainer.modules.index')
                ->with('error', 'You do not have permission to edit this module.');
        }

        // Get trainer's courses for the dropdown
        $courseIds = CourseTrainer::where('trainer_id', $trainerId)->pluck('course_id');
        $courses = Course::whereIn('id', $courseIds)->get();

        return view('frontend.userPanel.trainer.modules.edit', compact('module', 'courses'));
    }

    public function update(Request $request, CourseModule $module)
    {
        $trainerId = Auth::guard('trainer')->user()->id;

        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'module_title' => 'required|string|max:255',
            'module_description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:1',
        ]);

        // Verify trainer owns this course
        $courseTrainer = CourseTrainer::where('trainer_id', $trainerId)
            ->where('course_id', $request->course_id)
            ->first();

        if (!$courseTrainer) {
            return redirect()->back()
                ->with('error', 'You do not have permission to update this module.');
        }

        try {
            $module->update([
                'course_id' => $request->course_id,
                'module_number' => $request->sort_order ?? $module->sort_order, // Update module_number with sort_order
                'module_title' => $request->module_title,
                'module_description' => $request->module_description,
                'sort_order' => $request->sort_order ?? $module->sort_order,
            ]);

            return redirect()->route('trainer.modules.index')
                ->with('success', 'Module updated successfully.');

        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating module: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(CourseModule $module)
    {
        $trainerId = Auth::guard('trainer')->user()->id;

        // Verify trainer owns this course
        $courseTrainer = CourseTrainer::where('trainer_id', $trainerId)
            ->where('course_id', $module->course_id)
            ->first();

        if (!$courseTrainer) {
            return redirect()->route('trainer.modules.index')
                ->with('error', 'You do not have permission to delete this module.');
        }

        try {
            $module->delete();

            return redirect()->route('trainer.modules.index')
                ->with('success', 'Module deleted successfully.');

        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Error deleting module: ' . $e->getMessage());
        }
    }
}
