<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\BatchTemplate;
use App\Models\Course;
use App\Services\BatchContentService;
use Illuminate\Http\Request;
use Exception;

class BatchTemplateController extends Controller
{
    protected $batchContentService;

    public function __construct(BatchContentService $batchContentService)
    {
        $this->middleware('auth');
        $this->batchContentService = $batchContentService;
    }

    /**
     * Display a listing of batch templates.
     */
    public function index(Request $request)
    {
        $query = BatchTemplate::with(['course', 'sourceBatch', 'creator']);

        // Filter by course if specified
        if ($request->course_id) {
            $query->forCourse($request->course_id);
        }

        // Filter by global templates
        if ($request->global_only) {
            $query->global();
        }

        $templates = $query->active()->popular()->paginate(15);
        $courses = Course::orderBy('title')->get();

        return view('backend.pages.batch.templates.index', compact('templates', 'courses'));
    }

    /**
     * Show the form for creating a new template.
     */
    public function create(Request $request)
    {
        $courses = Course::orderBy('title')->get();
        $sourceBatchId = $request->source_batch_id;

        return view('backend.pages.batch.templates.create', compact('courses', 'sourceBatchId'));
    }

    /**
     * Store a newly created template.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:batch_templates,name',
            'description' => 'nullable|string',
            'course_id' => 'nullable|exists:courses,id',
            'source_batch_id' => 'required|exists:batches,id',
            'content_settings' => 'array',
            'customization_options' => 'array',
            'is_global' => 'boolean',
        ]);

        try {
            $template = BatchTemplate::create([
                'name' => $request->name,
                'description' => $request->description,
                'course_id' => $request->is_global ? null : $request->course_id,
                'source_batch_id' => $request->source_batch_id,
                'content_settings' => $request->content_settings ?: [
                    'include_lessons' => true,
                    'include_modules' => true,
                    'include_assignments' => true,
                    'include_quizzes' => true,
                ],
                'customization_options' => $request->customization_options ?: [],
                'is_global' => $request->is_global ?? false,
                'is_active' => true,
                'created_by' => auth()->id(),
            ]);

            return redirect()
                ->route('admin.batch.templates.index')
                ->with('success', 'Template created successfully.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to create template: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified template.
     */
    public function show(BatchTemplate $template)
    {
        $template->load(['course', 'sourceBatch.course', 'creator']);
        
        // Get template usage statistics
        $usageStats = [
            'total_usage' => $template->usage_count,
            'recent_batches' => $template->createdBatches()->latest()->take(5)->get(),
        ];

        return view('backend.pages.batch.templates.show', compact('template', 'usageStats'));
    }

    /**
     * Show the form for editing the specified template.
     */
    public function edit(BatchTemplate $template)
    {
        $courses = Course::orderBy('title')->get();
        
        return view('backend.pages.batch.templates.edit', compact('template', 'courses'));
    }

    /**
     * Update the specified template.
     */
    public function update(Request $request, BatchTemplate $template)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:batch_templates,name,' . $template->id,
            'description' => 'nullable|string',
            'course_id' => 'nullable|exists:courses,id',
            'content_settings' => 'array',
            'customization_options' => 'array',
            'is_global' => 'boolean',
            'is_active' => 'boolean',
        ]);

        try {
            $template->update([
                'name' => $request->name,
                'description' => $request->description,
                'course_id' => $request->is_global ? null : $request->course_id,
                'content_settings' => $request->content_settings ?: $template->content_settings,
                'customization_options' => $request->customization_options ?: $template->customization_options,
                'is_global' => $request->is_global ?? $template->is_global,
                'is_active' => $request->is_active ?? $template->is_active,
            ]);

            return redirect()
                ->route('admin.batch.templates.index')
                ->with('success', 'Template updated successfully.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to update template: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified template.
     */
    public function destroy(BatchTemplate $template)
    {
        try {
            $templateName = $template->name;
            $template->delete();

            return redirect()
                ->route('admin.batch.templates.index')
                ->with('success', "Template '{$templateName}' deleted successfully.");
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to delete template: ' . $e->getMessage());
        }
    }

    /**
     * Toggle template active status.
     */
    public function toggleStatus(BatchTemplate $template)
    {
        try {
            $template->update(['is_active' => !$template->is_active]);
            
            $status = $template->is_active ? 'activated' : 'deactivated';
            
            return response()->json([
                'success' => true,
                'message' => "Template {$status} successfully.",
                'is_active' => $template->is_active
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Duplicate a template.
     */
    public function duplicate(BatchTemplate $template)
    {
        try {
            $newTemplate = $template->replicate();
            $newTemplate->name = $template->name . ' (Copy)';
            $newTemplate->usage_count = 0;
            $newTemplate->created_by = auth()->id();
            $newTemplate->save();

            return redirect()
                ->route('admin.batch.templates.edit', $newTemplate)
                ->with('success', 'Template duplicated successfully. You can now customize it.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to duplicate template: ' . $e->getMessage());
        }
    }

    /**
     * Export template configuration.
     */
    public function export(BatchTemplate $template)
    {
        $template->load(['sourceBatch']);
        
        $exportData = [
            'template' => $template->only(['name', 'description', 'content_settings', 'customization_options']),
            'source_batch_content' => $template->sourceBatch->getAllContent(),
            'export_date' => now()->toISOString(),
            'exported_by' => auth()->user()->name,
        ];

        $filename = 'batch_template_' . $template->id . '_' . now()->format('Y-m-d') . '.json';

        return response()->json($exportData)
                        ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Get templates for AJAX requests.
     */
    public function getTemplates(Request $request)
    {
        $query = BatchTemplate::active();

        if ($request->course_id) {
            $query->forCourse($request->course_id);
        }

        if ($request->global_only) {
            $query->global();
        }

        $templates = $query->popular()->get(['id', 'name', 'description', 'usage_count', 'is_global']);

        return response()->json($templates);
    }
}
