<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TestimonialStoreRequest extends FormRequest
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
            'designation' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // Accept only valid image formats
            'rating' => 'required|numeric|min:0|max:5', // Ensure rating is between 0 and 5
            'content' => 'required|string|max:1000', // Limit the length of the testimonial content
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The name field is required.',
            'name.string' => 'The name must be a valid string.',
            'name.max' => 'The name may not be greater than 255 characters.',

            'designation.required' => 'The designation field is required.',
            'designation.string' => 'The designation must be a valid string.',
            'designation.max' => 'The designation may not be greater than 255 characters.',

            'image.image' => 'The uploaded file must be an image.',
            'image.mimes' => 'The image must be a file of type: jpg, jpeg, png.',
            'image.max' => 'The image size may not exceed 2MB.',

            'rating.required' => 'The rating field is required.',
            'rating.numeric' => 'The rating must be a number.',
            'rating.min' => 'The rating must be at least 0.',
            'rating.max' => 'The rating may not be greater than 5.',

            'content.required' => 'The testimonial content is required.',
            'content.string' => 'The testimonial content must be valid text.',
            'content.max' => 'The testimonial content may not exceed 1000 characters.',
        ];
    }
}
