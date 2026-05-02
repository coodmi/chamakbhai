<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InstructorApplicationRequest extends FormRequest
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
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:instructor_applications,email',
            'phone' => 'required|string|max:15',
            'address' => 'nullable|string|max:500',
            'linkedin_profile' => 'nullable|url|max:255',
            'expertise_area' => 'required|string|in:digital_marketing,web_development,graphic_design,freelancing,other',
            'years_of_experience' => 'required|string|max:50',
            'fiverr_upwork_profile' => 'required|url|max:255',
            'why_join' => 'required|string|min:100|max:1000',
            'portfolio' => 'nullable|file|mimes:pdf,doc,docx|max:5120', // 5MB max
        ];
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            'full_name.required' => 'Full name is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email has already been used for an application.',
            'phone.required' => 'Phone number is required.',
            'linkedin_profile.url' => 'Please enter a valid LinkedIn URL.',
            'expertise_area.required' => 'Please select your area of expertise.',
            'expertise_area.in' => 'Please select a valid expertise area.',
            'years_of_experience.required' => 'Years of experience is required.',
            'fiverr_upwork_profile.required' => 'Fiverr & Upwork profile link is required.',
            'fiverr_upwork_profile.url' => 'Please enter a valid Fiverr or Upwork profile URL.',
            'why_join.required' => 'Please tell us why you want to join as an instructor.',
            'why_join.min' => 'Please provide at least 100 characters explaining why you want to join.',
            'why_join.max' => 'Your response should not exceed 1000 characters.',
            'portfolio.file' => 'Portfolio must be a valid file.',
            'portfolio.mimes' => 'Portfolio must be a PDF, DOC, or DOCX file.',
            'portfolio.max' => 'Portfolio file size should not exceed 5MB.',
        ];
    }
}
