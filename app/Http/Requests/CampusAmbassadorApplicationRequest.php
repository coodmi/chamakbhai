<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CampusAmbassadorApplicationRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:campus_ambassador_applications,email',
            'phone' => 'required|string|max:15',
            'university' => 'required|string|max:255',
            'student_id' => 'required|string|max:50',
            'year_of_study' => 'required|string|max:50',
            'course_of_study' => 'required|string|max:255',
            'why_join' => 'required|string|min:100|max:1000',
            'experience' => 'nullable|string|max:1000',
            'facebook' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255',
            'twitter' => 'nullable|url|max:255',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Full name is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email has already been used for an application.',
            'phone.required' => 'Phone number is required.',
            'university.required' => 'University name is required.',
            'student_id.required' => 'Student ID is required.',
            'year_of_study.required' => 'Year of study is required.',
            'course_of_study.required' => 'Course of study is required.',
            'why_join.required' => 'Please tell us why you want to join as a campus ambassador.',
            'why_join.min' => 'Please provide at least 100 characters explaining why you want to join.',
            'why_join.max' => 'Your response should not exceed 1000 characters.',
            'experience.max' => 'Experience description should not exceed 1000 characters.',
            'facebook.url' => 'Please enter a valid Facebook URL.',
            'instagram.url' => 'Please enter a valid Instagram URL.',
            'linkedin.url' => 'Please enter a valid LinkedIn URL.',
            'twitter.url' => 'Please enter a valid Twitter URL.',
            'resume.file' => 'Resume must be a valid file.',
            'resume.mimes' => 'Resume must be a PDF, DOC, or DOCX file.',
            'resume.max' => 'Resume file size should not exceed 2MB.',
        ];
    }
}
