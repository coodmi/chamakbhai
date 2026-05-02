<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Course;
use App\Models\BatchTemplate;
use App\Services\BatchService;
use App\Services\BatchContentService;
use Illuminate\Http\Request;
use Exception;

class BatchController extends Controller
{
    protected $batchService;
    protected $batchContentService;

    public function __construct(BatchService $batchService, BatchContentService $batchContentService)
    {
        $this->middleware('auth');
        $this->batchService = $batchService;
        $this->batchContentService = $batchContentService;
    }

    /**
     * Display list of courses for batch management.
     */
    public function courseList()
    {
        $courses = Course::with(['batches' => function($query) {
            $query->orderBy('batch_number', 'desc');
        }])->orderBy('title')->get();

        return view('backend.pages.batch.course-list', compact('courses'));
    }

    /**
     * Display batches for a specific course.
     */
    public function index(Course $course)
    {
        $statistics = $this->batchService->getBatchStatistics($course);

        return view('backend.pages.batch.index', compact('course', 'statistics'));
    }

    /**
     * Show the batch creation wizard.
     */
    public function create(Course $course)
    {
        // Get previous batches for copying options
        $previousBatches = $course->batches()
                                 ->orderBy('batch_number', 'desc')
                                 ->get();

        // Get available templates (if BatchTemplate exists)
        $templates = collect();
        if (class_exists('App\Models\BatchTemplate')) {
            $templates = BatchTemplate::forCourse($course->id)
                                     ->active()
                                     ->popular()
                                     ->get();
        }

        return view('backend.pages.batch.create-wizard', compact('course', 'previousBatches', 'templates'));
    }

    /**
     * Store a newly created batch with content strategy.
     */
    public function store(Request $request, Course $course)
    {
        // Validate batch data
        $batchData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'max_students' => 'required|integer|min:1|max:1000',
            'enrollment_starts_at' => 'nullable|date',
            'enrollment_ends_at' => 'nullable|date|after_or_equal:enrollment_starts_at',
        ]);

        // Validate content options
        $contentOptions = $request->validate([
            'content_strategy' => 'required|in:copy_previous,copy_template,inherit_course,start_fresh',
            'template_id' => 'nullable|exists:batch_templates,id',
            'modify_content' => 'boolean',
            'copy_lessons' => 'boolean',
            'copy_modules' => 'boolean',
            'copy_assignments' => 'boolean',
            'copy_quizzes' => 'boolean',
        ]);

        try {
            $batch = $this->batchContentService->createBatchWithContent($course, $batchData, $contentOptions);

            return redirect()
                ->route('admin.course.batch.content.edit', [$course, $batch])
                ->with('success', 'Batch created successfully! You can now customize the content.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to create batch: ' . $e->getMessage());
        }
    }

    /**
     * Activate a specific batch.
     */
    public function activate(Course $course, Batch $batch)
    {
        try {
            $this->batchService->activateBatch($batch);

            return redirect()
                ->route('admin.course.batch.index', $course)
                ->with('success', 'Batch #' . $batch->batch_number . ' has been activated.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to activate batch: ' . $e->getMessage());
        }
    }

    /**
     * Deactivate the current active batch.
     */
    public function deactivate(Course $course)
    {
        try {
            $this->batchService->deactivateCurrentBatch($course);

            return redirect()
                ->route('admin.course.batch.index', $course)
                ->with('success', 'Current active batch has been deactivated.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to deactivate batch: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing a batch.
     */
    public function edit(Course $course, Batch $batch)
    {
        return view('backend.pages.batch.edit', compact('course', 'batch'));
    }

    /**
     * Update the specified batch.
     */
    public function update(Request $request, Course $course, Batch $batch)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'max_students' => 'required|integer|min:1|max:1000',
        ]);

        try {
            $this->batchService->updateBatch($batch, $request->all());

            return redirect()
                ->route('admin.course.batch.index', $course)
                ->with('success', 'Batch updated successfully.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to update batch: ' . $e->getMessage());
        }
    }

    /**
     * Show detailed statistics for a batch.
     */
    public function show(Course $course, Batch $batch)
    {
        $batch->load(['studentCourses.student']);

        return view('backend.pages.batch.show', compact('course', 'batch'));
    }

    /**
     * Delete a batch.
     */
    public function destroy(Course $course, Batch $batch)
    {
        try {
            // Check if batch has enrollments
            if ($batch->studentCourses()->count() > 0) {
                return redirect()
                    ->back()
                    ->with('error', 'Cannot delete batch with enrolled students. Please move students to another batch first.');
            }

            $batchNumber = $batch->batch_number;
            $batch->delete();

            return redirect()
                ->route('admin.course.batch.index', $course)
                ->with('success', "Batch #{$batchNumber} has been deleted successfully.");
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to delete batch: ' . $e->getMessage());
        }
    }

    // ========== NEW BATCH CONTENT MANAGEMENT METHODS ==========

    /**
     * Show batch content management interface.
     */
    public function editContent(Course $course, Batch $batch)
    {
        $batch->load([
            'batchLessons.lesson',
            'batchModules.module',
            'batchAssignments.assignment',
            'batchQuizzes.quiz'
        ]);

        // Get available content that can be added to the batch
        $availableContent = [
            'lessons' => $this->batchContentService->getAvailableContent($batch, 'lessons'),
            'modules' => $this->batchContentService->getAvailableContent($batch, 'modules'),
            'assignments' => $this->batchContentService->getAvailableContent($batch, 'assignments'),
            'quizzes' => $this->batchContentService->getAvailableContent($batch, 'quizzes'),
        ];

        return view('backend.pages.batch.content.edit', compact('course', 'batch', 'availableContent'));
    }

    /**
     * Add content to a batch.
     */
    public function addContent(Request $request, Course $course, Batch $batch)
    {
        $request->validate([
            'content_type' => 'required|in:lessons,modules,assignments,quizzes',
            'content_ids' => 'required|array',
            'content_ids.*' => 'integer',
        ]);

        try {
            $this->batchContentService->addContentToBatch(
                $batch,
                $request->content_type,
                $request->content_ids,
                $request->only(['is_active', 'sort_order'])
            );

            return redirect()
                ->route('admin.course.batch.content.edit', [$course, $batch])
                ->with('success', ucfirst($request->content_type) . ' added to batch successfully.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to add content: ' . $e->getMessage());
        }
    }

    /**
     * Remove content from a batch.
     */
    public function removeContent(Request $request, Course $course, Batch $batch)
    {
        $request->validate([
            'content_type' => 'required|in:lessons,modules,assignments,quizzes',
            'content_ids' => 'required|array',
            'content_ids.*' => 'integer',
        ]);

        try {
            $this->batchContentService->removeContentFromBatch(
                $batch,
                $request->content_type,
                $request->content_ids
            );

            return redirect()
                ->route('admin.course.batch.content.edit', [$course, $batch])
                ->with('success', ucfirst($request->content_type) . ' removed from batch successfully.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to remove content: ' . $e->getMessage());
        }
    }

    /**
     * Update batch content settings.
     */
    public function updateContent(Request $request, Course $course, Batch $batch)
    {
        $request->validate([
            'content_type' => 'required|in:lessons,modules,assignments,quizzes',
            'content_id' => 'required|integer',
            'updates' => 'required|array',
        ]);

        try {
            $this->batchContentService->updateBatchContent(
                $batch,
                $request->content_type,
                $request->content_id,
                $request->updates
            );

            return response()->json(['success' => true, 'message' => 'Content updated successfully.']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    /**
     * Compare two batches.
     */
    public function compare(Course $course, Batch $batch1, Batch $batch2)
    {
        $comparison = $this->batchContentService->compareBatches($batch1, $batch2);

        return view('backend.pages.batch.compare', compact('course', 'batch1', 'batch2', 'comparison'));
    }

    /**
     * Create template from batch.
     */
    public function createTemplate(Request $request, Course $course, Batch $batch)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_global' => 'boolean',
            'content_settings' => 'array',
        ]);

        try {
            $template = $this->batchContentService->createTemplateFromBatch($batch, $request->all());

            return redirect()
                ->route('admin.course.batch.index', $course)
                ->with('success', 'Template "' . $template->name . '" created successfully.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Failed to create template: ' . $e->getMessage());
        }
    }

    /**
     * Bulk update batch content order.
     */
    public function updateContentOrder(Request $request, Course $course, Batch $batch)
    {
        $request->validate([
            'content_type' => 'required|in:lessons,modules,assignments,quizzes',
            'order' => 'required|array',
            'order.*' => 'integer',
        ]);

        try {
            $contentType = $request->content_type;
            $order = $request->order;

            foreach ($order as $index => $contentId) {
                $this->batchContentService->updateBatchContent(
                    $batch,
                    $contentType,
                    $contentId,
                    ['sort_order' => $index + 1]
                );
            }

            return response()->json(['success' => true, 'message' => 'Order updated successfully.']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    /**
     * Bulk toggle content status.
     */
    public function toggleContentStatus(Request $request, Course $course, Batch $batch)
    {
        $request->validate([
            'content_type' => 'required|in:lessons,modules,assignments,quizzes',
            'content_ids' => 'required|array',
            'content_ids.*' => 'integer',
            'is_active' => 'required|boolean',
        ]);

        try {
            foreach ($request->content_ids as $contentId) {
                $this->batchContentService->updateBatchContent(
                    $batch,
                    $request->content_type,
                    $contentId,
                    ['is_active' => $request->is_active]
                );
            }

            $status = $request->is_active ? 'enabled' : 'disabled';
            return response()->json(['success' => true, 'message' => "Content {$status} successfully."]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }
}
