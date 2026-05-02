<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RecruiterJobStoreRequest extends FormRequest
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
            'title' => 'required',
            'experience' => 'required',
            'salary_id' => 'required',
            'dept_id' => 'required',
            'role_id' => 'required',
            'company_id' => 'required',
            'location' => 'required',
            'descriptions' => 'required',
            'job_descriptions' => 'required',
            'question' => 'nullable',
            'answer' => 'nullable'
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Job title must be given.',
            'experience.required' => 'Required experience must be given.',
            'salary_id.required' => 'Salary range must be seleced.',
            'dept_id.required' => 'Department must be seleced.',
            'role_id.required' => 'Designated role must be seleced.',
            'company_id.required' => 'Company must be seleced.',
            'location.required' => 'Job location must be given.',
            'descriptions.required' => 'Description must be given.',
            'job_descriptions.required' => 'Job Description must be given.'
        ];
    }
}
