<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TrainerAssignmentStoreRequest extends FormRequest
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
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content' => 'required|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx',
            'file_1' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx',
            'file_2' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx',
            'deadline' => 'required|date|after:today',
            'mark' => 'required|numeric|min:0|max:100',
            'is_active' => 'nullable|boolean',
        ];
    }

    /**
    * Get custom error messages for validation rules.
    */
    public function messages(): array
    {
        return [
            'course_id.required' => 'Please select a course for this assignment.',
            'course_id.exists' => 'The selected course is invalid.',
            'title.required' => 'Assignment title is required.',
            'title.max' => 'Assignment title cannot exceed 255 characters.',
            'content.required' => 'Assignment content is required.',
            'file.mimes' => 'The main file must be a PDF, DOC, DOCX, PPT, or PPTX file.',
            'file_1.mimes' => 'The second file must be a PDF, DOC, DOCX, PPT, or PPTX file.',
            'file_2.mimes' => 'The third file must be a PDF, DOC, DOCX, PPT, or PPTX file.',
            'deadline.required' => 'Please specify a deadline for the assignment.',
            'deadline.date' => 'The deadline must be a valid date.',
            'deadline.after' => 'The deadline must be a future date.',
            'mark.required' => 'Please assign a mark for the assignment.',
            'mark.numeric' => 'The mark must be a number.',
            'mark.min' => 'The mark cannot be less than 0.',
            'mark.max' => 'The mark cannot exceed 100.',
        ];
    }
}
