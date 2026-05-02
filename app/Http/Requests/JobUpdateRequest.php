<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JobUpdateRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'experience' => 'required|string|max:255',
            'salary_id' => 'required|exists:salaries,id',
            'dept_id' => 'required|exists:departments,id',
            'company_id' => 'required|exists:company_types,id',
            'role_id' => 'required|exists:role_categories,id',
            'location' => 'required|string|max:255',
            'descriptions' => 'nullable|string',
            'job_descriptions' => 'required|string',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Title is required.',
            'title.string' => 'Title must be a string.',
            'title.max' => 'Title may not be greater than 255 characters.',
            'experience.required' => 'Experience is required.',
            'experience.string' => 'Experience must be a string.',
            'experience.max' => 'Experience may not be greater than 255 characters.',
            'salary_id.required' => 'Salary ID is required.',
            'salary_id.exists' => 'The selected salary does not exist.',
            'dept_id.required' => 'Department ID is required.',
            'dept_id.exists' => 'The selected department does not exist.',
            'company_id.required' => 'Company Type ID is required.',
            'company_id.exists' => 'The selected Company Type does not exist.',
            'role_id.required' => 'Role Category ID is required.',
            'role_id.exists' => 'The selected Role Category does not exist.',
            'location.required' => 'Location is required.',
            'location.string' => 'Location must be a string.',
            'location.max' => 'Location may not be greater than 255 characters.',
            'descriptions.string' => 'Descriptions must be a string.',
            'job_descriptions.required' => 'Job descriptions are required.',
            'job_descriptions.string' => 'Job descriptions must be a string.',
        ];
    }
}
