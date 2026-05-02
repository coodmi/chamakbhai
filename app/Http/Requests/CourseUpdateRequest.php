<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseUpdateRequest extends FormRequest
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
            'title' => 'required|max:255',
            'price' => 'required',
            'discount_price' => 'sometimes',
            'description' => 'required',
            'start_date' => 'nullable',
            'duration' => 'sometimes',
            'batch_no' => 'nullable|numeric',
            'schedule' => 'nullable|max:255',
            'image' => 'sometimes|mimes:png,jpg,jpeg,webp,svg',
            'certificate' => 'sometimes|mimes:png,jpg,jpeg,webp,svg',
            'intro_video' => 'nullable',
            'type' => 'required',
            'is_installment' => 'nullable'
        ];
    }

    public function messages()
    {
        return [
            'title' => 'Course title must be given.',
            'price' => 'Course Price must be given.',
            'description' => 'Course description must be given.',
            'start_date' => 'Course Starting date must be given.',
            'duration' => 'Course duration must be given.',
            'batch_no' => 'Course bach number must be given.',
            'schedule' => 'Course schedule must be given.',
            'intro_video' => 'Course intro video link must be given.',
            'type' => 'Course type must be given.'
        ];
    }
}
