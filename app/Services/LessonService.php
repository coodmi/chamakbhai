<?php

namespace App\Services;

use App\Constants\Constants;
use App\Interfaces\CrudControllerInterface;
use App\Models\LessionTopic;
use App\Models\Lesson;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LessonService
{
    public function store(array $data, $request)
    {
        // Create the lesson
        $lession = Lesson::create([
            'course_id' => $request->course_id,
            'trainer_id' => auth()->guard('trainer')->user()->id ?? 0,
            'module_number' => $request->module_number,
            'day_number' => $request->day_number,
            'short_description' => $request->short_description,
            'video' => $request->video,
            'is_locked' => $request->is_locked ?? false,
            'duration_minutes' => $request->duration_minutes,
        ]);

        // Create lesson topics
        foreach ($request->topic_name as $topic) {
            LessionTopic::create([
                'lession_id' => $lession->getAttribute('id'),
                'topic_name' => $topic,
            ]);
        }

        return $lession;
    }

    public function edit($model)
    {
        //
    }

    public function update($lessonOrId, $request)
    {
        // Handle both Lesson model and ID parameter
        if ($lessonOrId instanceof Lesson) {
            $lesson = $lessonOrId;
        } else {
            $lesson = Lesson::findOrFail($lessonOrId);
        }

        // Convert request to array if it's a request object
        $data = is_array($request) ? $request : $request->all();

        // Update the lesson
        $lesson->update([
            'course_id' => $data['course_id'],
            'trainer_id' => auth()->guard('trainer')->user()->id ?? 0,
            'module_number' => $data['module_number'],
            'day_number' => $data['day_number'],
            'short_description' => $data['short_description'],
            'video' => $data['video'],
            'is_locked' => $data['is_locked'] ?? false,
            'duration_minutes' => $data['duration_minutes'],
        ]);

        // Update lesson topics if provided
        if (isset($data['topic_name']) && is_array($data['topic_name'])) {
            // Delete existing topics
            $lesson->topics()->delete();

            // Create new topics
            foreach ($data['topic_name'] as $topic) {
                if (!empty($topic)) {
                    LessionTopic::create([
                        'lession_id' => $lesson->id,
                        'topic_name' => $topic,
                    ]);
                }
            }
        }

        return $lesson;
    }

    public function updateTopic($topicId, $request)
    {
        // Find the lesson topic
        $lessonTopic = LessionTopic::findOrFail($topicId);
        $lesson = $lessonTopic->lession;

        // Convert request to array if it's a request object
        $data = is_array($request) ? $request : $request->all();

        // Update the lesson topic
        $lessonTopic->update([
            'topic_name' => $data['topic_name'],
        ]);

        // Update the associated lesson
        $lesson->update([
            'course_id' => $data['course_id'],
            'trainer_id' => auth()->guard('trainer')->user()->id ?? 0,
            'module_number' => $data['module_number'],
            'day_number' => $data['day_number'],
            'short_description' => $data['short_description'],
            'video' => $data['video'],
            'is_locked' => $data['is_locked'] ?? false,
            'duration_minutes' => $data['duration_minutes'] ?? null,
        ]);

        return $lessonTopic;
    }

    public function destroy($model)
    {
        $model->delete();
    }

    public function active($model)
    {
        $model->is_active = Constants::INACTIVE;
        $model->save();
        return $model;
    }

    public function inactive($model)
    {
        $model->is_active = Constants::ISACTIVE;
        $model->save();
        return $model;
    }
}
