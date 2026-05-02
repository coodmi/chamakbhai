<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseStoreRequest extends FormRequest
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
            'image' => 'required|mimes:png,jpg,jpeg,webp,svg',
            'certificate' => 'required|mimes:png,jpg,jpeg,webp,svg',
            'intro_video' => 'nullable',
            'type' => 'required',
            'trainer_id' => 'required|array|min:1', // Ensure at least one trainer is selected
            'trainer_id.*' => 'exists:trainers,id', // Each trainer ID must exist in the trainers table
            'support_trainer_id' => 'nullable|array', // Support trainer is optional
            'support_trainer_id.*' => 'exists:trainers,id', // Each support trainer ID must exist in the trainers table
            'project_name' => 'required|array|min:1', // Ensure at least one project name is provided
            'project_name.*' => 'required|string|max:255',
            'what_you_get' => 'required|array|min:1', // Ensure at least one project name is provided
            'what_you_get.*' => 'required|string|max:255',
        ];
    }


    public function messages()
    {
        return [
            'title.required' => 'Course title must be provided.',
            'title.max' => 'Course title must not exceed 255 characters.',
            'price.required' => 'Course price must be provided.',
            'description.required' => 'Course description must be provided.',
            'start_date.nullable' => 'Course start date is optional.',
            'duration.required' => 'Course duration must be provided.',
            'batch_no.numeric' => 'Course batch number must be a numeric value.',
            'schedule.max' => 'Course schedule must not exceed 255 characters.',
            'image.required' => 'Course image must be provided.',
            'image.mimes' => 'Course image must be of type: png, jpg, jpeg, webp, or svg.',
            'intro_video.required' => 'Course intro video link must be provided.',
            'type.required' => 'Course type must be specified.',
            'trainer_id.required' => 'At least one trainer must be selected.',
            'trainer_id.array' => 'Trainer selection must be an array.',
            'trainer_id.*.exists' => 'Selected trainer is invalid or does not exist.',
            'support_trainer_id.array' => 'Support trainer selection must be an array.',
            'support_trainer_id.*.exists' => 'Selected support trainer is invalid or does not exist.',
            'project_name.required' => 'At least one project name must be provided.',
            'project_name.array' => 'Project names must be provided as an array.',
            'project_name.*.required' => 'Each project name is required.',
            'project_name.*.string' => 'Each project name must be a valid string.',
            'project_name.*.max' => 'Each project name must not exceed 255 characters.',

            'what_you_get.required' => 'At least one what you get must be provided.',
            'what_you_get.array' => 'What you get must be provided as an array.',
            'what_you_get.*.required' => 'Each what you get is required.',
            'what_you_get.*.string' => 'Each what you get must be a valid string.',
            'what_you_get.*.max' => 'Each what you get must not exceed 255 characters.',
        ];
    }

}
