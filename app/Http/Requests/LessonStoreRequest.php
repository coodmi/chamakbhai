<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LessonStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'course_id' => 'required',
            'short_description' => 'required',
            'topic_name' => 'required|array|min:1',
            'topic_name.*' => 'required|string|max:255',
            'video' => 'sometimes',
            'is_locked' => 'required|boolean',
            'duration_minutes' => 'nullable|integer|min:1|max:999',
        ];
    }

    public function messages()
    {
        return[
            'course_id.required' => 'Course must be Selected',
            'title.required' => 'Title field is required',
            'short_description.required' => 'Short description field is required',
            'topic_name.required' => 'At least one topic name must be provided.',
            'topic_name.array' => 'Topic names must be provided as an array.',
            'topic_name.*.required' => 'Each topic name is required.',
            'topic_name.*.string' => 'Each topic name must be a valid string.',
            'topic_name.*.max' => 'Each topic name must not exceed 255 characters.',
        ];
    }
}
