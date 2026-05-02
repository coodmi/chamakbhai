<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Assignment;
use Auth;
use Illuminate\Support\Str;
use App\Constants\Constants;
use Illuminate\Http\UploadedFile;

class TrainerAssignmentService
{
    public function store(array $data, $request)
    {
        $course = Course::find($request->course_id);
        $courseNameSlug = Str::slug($course->title);
        $filePaths = [];
        foreach (['file', 'file_1', 'file_2'] as $fileKey) {
            if ($request->hasFile($fileKey)) {
                $file = $request->file($fileKey);
                $fileName = time() . '_' . $fileKey . '.' . $file->extension();
                $filePath = public_path("assignments/{$courseNameSlug}");
                $file->move($filePath, $fileName);

                $filePaths[$fileKey] = url("assignments/{$courseNameSlug}/" . $fileName);
            } else {
                $filePaths[$fileKey] = null;
            }
        }
        Assignment::create([
            'course_id' => $request->course_id,
            'title' => $request->title,
            'description' => $request->description,
            'content' => $request->content,
            'file' => $filePaths['file'],
            'file_1' => $filePaths['file_1'],
            'file_2' => $filePaths['file_2'],
            'deadline' => $request->deadline,
            'mark' => $request->mark,
            'is_active' => $request->has('is_active') && $request->input('is_active') == 1 ? 1 : 0,
        ]);

        return $data;
    }

    public function update(Assignment $assignment, array $data)
    {
        $course = Course::find($data['course_id']);
        if (!$course) {
            throw new Exception('Course not found.');
        }

        $courseNameSlug = Str::slug($course->title);
        $filePaths = [];

        foreach (['file', 'file_1', 'file_2'] as $fileKey) {
            if (isset($data[$fileKey]) && $data[$fileKey] instanceof UploadedFile) {
                // Delete the existing file if it exists
                if ($assignment->{$fileKey}) {
                    $existingFilePath = public_path($assignment->{$fileKey});
                    if (file_exists($existingFilePath)) {
                        unlink($existingFilePath); // Delete the old file
                    }
                }

                // Upload the new file
                $file = $data[$fileKey];
                $fileName = time() . '_' . $fileKey . '.' . $file->extension();
                $filePath = public_path("assignments/{$courseNameSlug}");
                $file->move($filePath, $fileName);

                $filePaths[$fileKey] = url("assignments/{$courseNameSlug}/" . $fileName);
            } else {
                // Keep the existing file if no new file is uploaded
                $filePaths[$fileKey] = $assignment->{$fileKey};
            }
        }

        // Update the assignment
        $assignment->update([
            'course_id' => $data['course_id'],
            'title' => $data['title'],
            'description' => $data['description'],
            'content' => $data['content'],
            'file' => $filePaths['file'],
            'file_1' => $filePaths['file_1'],
            'file_2' => $filePaths['file_2'],
            'deadline' => $data['deadline'],
            'mark' => $data['mark'],
            'is_active' => isset($data['is_active']) && $data['is_active'] == 1 ? 1 : 0,
        ]);
    }

    public function destroy($model)
    {
        $model->delete();
    }



}
