<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LessonUpdateRequest extends FormRequest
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
            'video' => 'sometimes',
        ];
    }

    public function messages()
    {
        return[
            'course_id.required' => 'Course must be Selected',
            'title.required' => 'Title field is required',
            'short_description.required' => 'Short description field is required',
        ];
    }
}
