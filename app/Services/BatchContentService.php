<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\BatchLesson;
use App\Models\BatchModule;
use App\Models\BatchAssignment;
use App\Models\BatchQuiz;
use App\Models\BatchTemplate;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\CourseModule;
use App\Models\Assignment;
use App\Models\Quiz;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class BatchContentService
{
    protected $batchService;

    public function __construct(BatchService $batchService)
    {
        $this->batchService = $batchService;
    }

    /**
     * Create a new batch with content based on the specified strategy.
     */
    public function createBatchWithContent(Course $course, array $batchData, array $contentOptions)
    {
        return DB::transaction(function () use ($course, $batchData, $contentOptions) {
            // Create the batch first
            $batch = $this->batchService->createBatch($course, $batchData);
            
            // Update batch with additional fields
            $batch->update([
                'name' => $batchData['name'] ?? "Batch #{$batch->batch_number} - {$course->title}",
                'description' => $batchData['description'] ?? null,
                'content_strategy' => $contentOptions['content_strategy'],
                'status' => 'draft',
                'enrollment_starts_at' => $batchData['enrollment_starts_at'] ?? null,
                'enrollment_ends_at' => $batchData['enrollment_ends_at'] ?? null,
                'created_by' => auth()->id(),
            ]);

            // Handle content creation based on strategy
            switch ($contentOptions['content_strategy']) {
                case 'copy_previous':
                    $this->copyContentFromPreviousBatch($batch, $contentOptions);
                    break;
                case 'copy_template':
                    $this->copyContentFromTemplate($batch, $contentOptions);
                    break;
                case 'inherit_course':
                    $this->inheritContentFromCourse($batch, $contentOptions);
                    break;
                case 'start_fresh':
                    // No content copying, batch starts empty
                    break;
            }

            return $batch;
        });
    }

    /**
     * Copy content from the previous batch of the same course.
     */
    public function copyContentFromPreviousBatch(Batch $newBatch, array $options)
    {
        $previousBatch = Batch::where('course_id', $newBatch->course_id)
            ->where('id', '!=', $newBatch->id)
            ->orderBy('batch_number', 'desc')
            ->first();

        if (!$previousBatch) {
            // If no previous batch, inherit from course
            $this->inheritContentFromCourse($newBatch, $options);
            return;
        }

        // Update batch to track source
        $newBatch->update(['template_source_batch_id' => $previousBatch->id]);

        // Copy content based on options
        if ($options['copy_lessons'] ?? true) {
            $this->copyBatchLessons($previousBatch, $newBatch, $options);
        }

        if ($options['copy_modules'] ?? true) {
            $this->copyBatchModules($previousBatch, $newBatch, $options);
        }

        if ($options['copy_assignments'] ?? true) {
            $this->copyBatchAssignments($previousBatch, $newBatch, $options);
        }

        if ($options['copy_quizzes'] ?? true) {
            $this->copyBatchQuizzes($previousBatch, $newBatch, $options);
        }
    }

    /**
     * Copy content from a saved template.
     */
    public function copyContentFromTemplate(Batch $newBatch, array $options)
    {
        $template = BatchTemplate::find($options['template_id']);
        
        if (!$template) {
            throw new Exception('Template not found');
        }

        $sourceBatch = $template->sourceBatch;
        
        if (!$sourceBatch) {
            throw new Exception('Template source batch not found');
        }

        // Update batch to track template source
        $newBatch->update(['template_source_batch_id' => $sourceBatch->id]);

        // Increment template usage
        $template->incrementUsage();

        // Copy content based on template settings
        $contentSettings = $template->content_settings ?: [];
        
        if ($contentSettings['include_lessons'] ?? true) {
            $this->copyBatchLessons($sourceBatch, $newBatch, $options);
        }

        if ($contentSettings['include_modules'] ?? true) {
            $this->copyBatchModules($sourceBatch, $newBatch, $options);
        }

        if ($contentSettings['include_assignments'] ?? true) {
            $this->copyBatchAssignments($sourceBatch, $newBatch, $options);
        }

        if ($contentSettings['include_quizzes'] ?? true) {
            $this->copyBatchQuizzes($sourceBatch, $newBatch, $options);
        }
    }

    /**
     * Inherit all content from the course (create default batch content).
     */
    public function inheritContentFromCourse(Batch $batch, array $options)
    {
        $course = $batch->course;

        // Create batch lessons from course lessons
        $lessons = $course->lessons()->where('is_active', true)->orderBy('module_number')->orderBy('day_number')->get();
        foreach ($lessons as $index => $lesson) {
            BatchLesson::create([
                'batch_id' => $batch->id,
                'lesson_id' => $lesson->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Create batch modules from course modules
        $modules = $course->modules()->active()->ordered()->get();
        foreach ($modules as $index => $module) {
            BatchModule::create([
                'batch_id' => $batch->id,
                'module_id' => $module->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Create batch assignments from course assignments
        $assignments = $course->assignments()->where('is_active', true)->get();
        foreach ($assignments as $index => $assignment) {
            BatchAssignment::create([
                'batch_id' => $batch->id,
                'assignment_id' => $assignment->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Create batch quizzes from course quizzes
        $quizzes = $course->quizzes()->where('is_active', true)->orderBy('sort_order')->get();
        foreach ($quizzes as $index => $quiz) {
            BatchQuiz::create([
                'batch_id' => $batch->id,
                'quiz_id' => $quiz->id,
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }
    }

    /**
     * Copy lessons from source batch to target batch.
     */
    protected function copyBatchLessons(Batch $sourceBatch, Batch $targetBatch, array $options)
    {
        $sourceLessons = $sourceBatch->batchLessons()->ordered()->get();
        
        foreach ($sourceLessons as $sourceLesson) {
            BatchLesson::create([
                'batch_id' => $targetBatch->id,
                'lesson_id' => $sourceLesson->lesson_id,
                'is_active' => $sourceLesson->is_active,
                'custom_title' => $options['modify_content'] ? null : $sourceLesson->custom_title,
                'custom_description' => $options['modify_content'] ? null : $sourceLesson->custom_description,
                'sort_order' => $sourceLesson->sort_order,
                'available_from' => $sourceLesson->available_from,
                'available_until' => $sourceLesson->available_until,
            ]);
        }
    }

    /**
     * Copy modules from source batch to target batch.
     */
    protected function copyBatchModules(Batch $sourceBatch, Batch $targetBatch, array $options)
    {
        $sourceModules = $sourceBatch->batchModules()->ordered()->get();
        
        foreach ($sourceModules as $sourceModule) {
            BatchModule::create([
                'batch_id' => $targetBatch->id,
                'module_id' => $sourceModule->module_id,
                'is_active' => $sourceModule->is_active,
                'custom_title' => $options['modify_content'] ? null : $sourceModule->custom_title,
                'custom_description' => $options['modify_content'] ? null : $sourceModule->custom_description,
                'sort_order' => $sourceModule->sort_order,
                'available_from' => $sourceModule->available_from,
                'available_until' => $sourceModule->available_until,
            ]);
        }
    }

    /**
     * Copy assignments from source batch to target batch.
     */
    protected function copyBatchAssignments(Batch $sourceBatch, Batch $targetBatch, array $options)
    {
        $sourceAssignments = $sourceBatch->batchAssignments()->ordered()->get();
        
        foreach ($sourceAssignments as $sourceAssignment) {
            BatchAssignment::create([
                'batch_id' => $targetBatch->id,
                'assignment_id' => $sourceAssignment->assignment_id,
                'is_active' => $sourceAssignment->is_active,
                'custom_title' => $options['modify_content'] ? null : $sourceAssignment->custom_title,
                'custom_description' => $options['modify_content'] ? null : $sourceAssignment->custom_description,
                'custom_deadline' => $sourceAssignment->custom_deadline,
                'custom_mark' => $sourceAssignment->custom_mark,
                'sort_order' => $sourceAssignment->sort_order,
            ]);
        }
    }

    /**
     * Copy quizzes from source batch to target batch.
     */
    protected function copyBatchQuizzes(Batch $sourceBatch, Batch $targetBatch, array $options)
    {
        $sourceQuizzes = $sourceBatch->batchQuizzes()->ordered()->get();
        
        foreach ($sourceQuizzes as $sourceQuiz) {
            BatchQuiz::create([
                'batch_id' => $targetBatch->id,
                'quiz_id' => $sourceQuiz->quiz_id,
                'is_active' => $sourceQuiz->is_active,
                'custom_title' => $options['modify_content'] ? null : $sourceQuiz->custom_title,
                'custom_description' => $options['modify_content'] ? null : $sourceQuiz->custom_description,
                'custom_settings' => $sourceQuiz->custom_settings,
                'sort_order' => $sourceQuiz->sort_order,
                'available_from' => $sourceQuiz->available_from,
                'available_until' => $sourceQuiz->available_until,
            ]);
        }
    }

    /**
     * Create a template from an existing batch.
     */
    public function createTemplateFromBatch(Batch $batch, array $templateData)
    {
        return BatchTemplate::create([
            'name' => $templateData['name'],
            'description' => $templateData['description'] ?? null,
            'course_id' => $templateData['is_global'] ? null : $batch->course_id,
            'source_batch_id' => $batch->id,
            'content_settings' => $templateData['content_settings'] ?? [
                'include_lessons' => true,
                'include_modules' => true,
                'include_assignments' => true,
                'include_quizzes' => true,
            ],
            'customization_options' => $templateData['customization_options'] ?? [],
            'is_global' => $templateData['is_global'] ?? false,
            'is_active' => true,
            'created_by' => auth()->id(),
        ]);
    }

    /**
     * Add content to a batch.
     */
    public function addContentToBatch(Batch $batch, string $contentType, array $contentIds, array $options = [])
    {
        switch ($contentType) {
            case 'lessons':
                return $this->addLessonsToBatch($batch, $contentIds, $options);
            case 'modules':
                return $this->addModulesToBatch($batch, $contentIds, $options);
            case 'assignments':
                return $this->addAssignmentsToBatch($batch, $contentIds, $options);
            case 'quizzes':
                return $this->addQuizzesToBatch($batch, $contentIds, $options);
            default:
                throw new Exception("Invalid content type: {$contentType}");
        }
    }

    /**
     * Remove content from a batch.
     */
    public function removeContentFromBatch(Batch $batch, string $contentType, array $contentIds)
    {
        switch ($contentType) {
            case 'lessons':
                return BatchLesson::where('batch_id', $batch->id)->whereIn('lesson_id', $contentIds)->delete();
            case 'modules':
                return BatchModule::where('batch_id', $batch->id)->whereIn('module_id', $contentIds)->delete();
            case 'assignments':
                return BatchAssignment::where('batch_id', $batch->id)->whereIn('assignment_id', $contentIds)->delete();
            case 'quizzes':
                return BatchQuiz::where('batch_id', $batch->id)->whereIn('quiz_id', $contentIds)->delete();
            default:
                throw new Exception("Invalid content type: {$contentType}");
        }
    }

    /**
     * Update batch content settings.
     */
    public function updateBatchContent(Batch $batch, string $contentType, int $contentId, array $updates)
    {
        switch ($contentType) {
            case 'lessons':
                return BatchLesson::where('batch_id', $batch->id)->where('lesson_id', $contentId)->update($updates);
            case 'modules':
                return BatchModule::where('batch_id', $batch->id)->where('module_id', $contentId)->update($updates);
            case 'assignments':
                return BatchAssignment::where('batch_id', $batch->id)->where('assignment_id', $contentId)->update($updates);
            case 'quizzes':
                return BatchQuiz::where('batch_id', $batch->id)->where('quiz_id', $contentId)->update($updates);
            default:
                throw new Exception("Invalid content type: {$contentType}");
        }
    }

    /**
     * Get available content for a batch (content not yet assigned).
     */
    public function getAvailableContent(Batch $batch, string $contentType)
    {
        $course = $batch->course;

        switch ($contentType) {
            case 'lessons':
                $assignedIds = $batch->batchLessons()->pluck('lesson_id');
                return $course->lessons()->whereNotIn('id', $assignedIds)->where('is_active', true)->get();
            case 'modules':
                $assignedIds = $batch->batchModules()->pluck('module_id');
                return $course->modules()->whereNotIn('id', $assignedIds)->active()->get();
            case 'assignments':
                $assignedIds = $batch->batchAssignments()->pluck('assignment_id');
                return $course->assignments()->whereNotIn('id', $assignedIds)->where('is_active', true)->get();
            case 'quizzes':
                $assignedIds = $batch->batchQuizzes()->pluck('quiz_id');
                return $course->quizzes()->whereNotIn('id', $assignedIds)->where('is_active', true)->get();
            default:
                throw new Exception("Invalid content type: {$contentType}");
        }
    }

    /**
     * Compare content between two batches.
     */
    public function compareBatches(Batch $batch1, Batch $batch2)
    {
        return [
            'lessons' => [
                'batch1_only' => $this->getContentDifference($batch1, $batch2, 'lessons'),
                'batch2_only' => $this->getContentDifference($batch2, $batch1, 'lessons'),
                'common' => $this->getCommonContent($batch1, $batch2, 'lessons'),
            ],
            'modules' => [
                'batch1_only' => $this->getContentDifference($batch1, $batch2, 'modules'),
                'batch2_only' => $this->getContentDifference($batch2, $batch1, 'modules'),
                'common' => $this->getCommonContent($batch1, $batch2, 'modules'),
            ],
            'assignments' => [
                'batch1_only' => $this->getContentDifference($batch1, $batch2, 'assignments'),
                'batch2_only' => $this->getContentDifference($batch2, $batch1, 'assignments'),
                'common' => $this->getCommonContent($batch1, $batch2, 'assignments'),
            ],
            'quizzes' => [
                'batch1_only' => $this->getContentDifference($batch1, $batch2, 'quizzes'),
                'batch2_only' => $this->getContentDifference($batch2, $batch1, 'quizzes'),
                'common' => $this->getCommonContent($batch1, $batch2, 'quizzes'),
            ],
        ];
    }

    /**
     * Get content that exists in batch1 but not in batch2.
     */
    protected function getContentDifference(Batch $batch1, Batch $batch2, string $contentType)
    {
        $relationMethod = 'batch' . ucfirst($contentType);
        $foreignKey = rtrim($contentType, 's') . '_id';

        $batch1Ids = $batch1->$relationMethod()->pluck($foreignKey);
        $batch2Ids = $batch2->$relationMethod()->pluck($foreignKey);

        return $batch1Ids->diff($batch2Ids);
    }

    /**
     * Get content that exists in both batches.
     */
    protected function getCommonContent(Batch $batch1, Batch $batch2, string $contentType)
    {
        $relationMethod = 'batch' . ucfirst($contentType);
        $foreignKey = rtrim($contentType, 's') . '_id';

        $batch1Ids = $batch1->$relationMethod()->pluck($foreignKey);
        $batch2Ids = $batch2->$relationMethod()->pluck($foreignKey);

        return $batch1Ids->intersect($batch2Ids);
    }

    // Helper methods for adding specific content types

    protected function addLessonsToBatch(Batch $batch, array $lessonIds, array $options)
    {
        foreach ($lessonIds as $index => $lessonId) {
            BatchLesson::create([
                'batch_id' => $batch->id,
                'lesson_id' => $lessonId,
                'is_active' => $options['is_active'] ?? true,
                'sort_order' => $options['sort_order'] ?? ($index + 1),
            ]);
        }
    }

    protected function addModulesToBatch(Batch $batch, array $moduleIds, array $options)
    {
        foreach ($moduleIds as $index => $moduleId) {
            BatchModule::create([
                'batch_id' => $batch->id,
                'module_id' => $moduleId,
                'is_active' => $options['is_active'] ?? true,
                'sort_order' => $options['sort_order'] ?? ($index + 1),
            ]);
        }
    }

    protected function addAssignmentsToBatch(Batch $batch, array $assignmentIds, array $options)
    {
        foreach ($assignmentIds as $index => $assignmentId) {
            BatchAssignment::create([
                'batch_id' => $batch->id,
                'assignment_id' => $assignmentId,
                'is_active' => $options['is_active'] ?? true,
                'sort_order' => $options['sort_order'] ?? ($index + 1),
            ]);
        }
    }

    protected function addQuizzesToBatch(Batch $batch, array $quizIds, array $options)
    {
        foreach ($quizIds as $index => $quizId) {
            BatchQuiz::create([
                'batch_id' => $batch->id,
                'quiz_id' => $quizId,
                'is_active' => $options['is_active'] ?? true,
                'sort_order' => $options['sort_order'] ?? ($index + 1),
            ]);
        }
    }
}
