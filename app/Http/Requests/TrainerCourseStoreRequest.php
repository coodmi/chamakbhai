<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TrainerCourseStoreRequest extends FormRequest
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
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|max:100',
            'description' => 'required|string',
            'start_date' => 'nullable|date',
            'duration' => 'required|string|max:255',
            'batch_no' => 'nullable|integer|min:1',
            'schedule' => 'nullable|string|max:255',
            'support_instructor' => 'nullable|string|max:255',
            'support_instructor_qualification' => 'nullable|string|max:255',
            'image' => 'required|file|image|mimes:jpeg,png,jpg,gif.webp|max:2048',
            'second_trainer_image' => 'required|file|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'intro_video' => 'nullable|string',
            'type' => 'required|in:recorded,live',
            'about' => 'required|string',
            'total_module' => 'required|integer|min:1',
            'total_class' => 'required|integer|min:1',
            'requirement' => 'required|string',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Course title is required.',
            'title.string' => 'Course title must be a string.',
            'title.max' => 'Course title cannot exceed 255 characters.',

            'price.required' => 'Price is required.',
            'price.numeric' => 'Price must be a valid number.',
            'price.min' => 'Price must be at least 0.',

            'discount_price.numeric' => 'Discount price must be a valid number.',
            'discount_price.min' => 'Discount price must be at least 0.',
            'discount_price.max' => 'Discount price cannot exceed 100.',

            'description.required' => 'Description is required.',

            'start_date.required' => 'Start date is required.',
            'start_date.date' => 'Start date must be a valid date.',

            'duration.required' => 'Duration is required.',
            'duration.string' => 'Duration must be a valid string.',
            'duration.max' => 'Duration cannot exceed 255 characters.',

            'batch_no.required' => 'Batch number is required.',
            'batch_no.integer' => 'Batch number must be an integer.',
            'batch_no.min' => 'Batch number must be at least 1.',

            'schedule.required' => 'Schedule is required.',
            'schedule.string' => 'Schedule must be a valid string.',
            'schedule.max' => 'Schedule cannot exceed 255 characters.',

            'support_instructor.required' => 'Support instructor is required.',
            'support_instructor.string' => 'Support instructor must be a valid string.',
            'support_instructor.max' => 'Support instructor cannot exceed 255 characters.',

            'support_instructor_qualification.required' => 'Support instructor qualification is required.',
            'support_instructor_qualification.string' => 'Support instructor qualification must be a valid string.',
            'support_instructor_qualification.max' => 'Support instructor qualification cannot exceed 255 characters.',

            'image.required' => 'Image is required.',
            'image.file' => 'Image must be a valid file.',
            'image.image' => 'Image must be a valid image format (jpeg, png, jpg, gif).',
            'image.mimes' => 'Image must be a jpeg, png, jpg, or gif format.',
            'image.max' => 'Image cannot exceed 2MB in size.',

            'intro_video.string' => 'Intro video must be a valid string.',

            'type.required' => 'Course type is required.',
            'type.in' => 'Course type must be either "recorded" or "live".',

            'about.required' => 'About course is required.',

            'total_module.required' => 'Total modules are required.',
            'total_module.integer' => 'Total modules must be an integer.',
            'total_module.min' => 'Total modules must be at least 1.',

            'total_class.required' => 'Total classes are required.',
            'total_class.integer' => 'Total classes must be an integer.',
            'total_class.min' => 'Total classes must be at least 1.',

            'requirement.required' => 'Requirements for the course are required.',
        ];
    }
}
