<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JobSeekerUpdateRequest extends FormRequest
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
            'first_name'    => 'required|string|max:255',
            'last_name'     => 'required|string|max:255',
            'gender'        => 'nullable|in:male,female',
            'designation'   => 'required|string|max:255',
            'email'         => ['required', 'string', 'email', 'max:255', Rule::unique('job_seekers')->ignore($this->route('jobSeeker'))],
            'phone'         => ['required', 'string', 'max:255', Rule::unique('job_seekers')->ignore($this->route('jobSeeker'))],
            'address'       => 'nullable|string',
            'country'       => 'nullable|string|max:255',
            'avatar'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'first_name.required'    => 'The first name is required.',
            'first_name.max'         => 'The first name must not exceed 255 characters.',
            'last_name.required'     => 'The last name is required.',
            'last_name.max'          => 'The last name must not exceed 255 characters.',
            'gender.in'              => 'The gender must be either male or female.',
            'email.required'         => 'The email is required.',
            'email.email'            => 'The email must be a valid email address.',
            'email.unique'           => 'The email has already been taken.',
            'phone.required'         => 'The phone number is required.',
            'phone.unique'           => 'The phone number has already been taken.',
            'address.string'         => 'The address must be a valid string.',
            'qualification.max'      => 'The qualification must not exceed 255 characters.',
            'country.max'            => 'The country must not exceed 255 characters.',
            'avatar.image'           => 'The avatar must be an image.',
            'avatar.mimes'           => 'The avatar must be a file of type: jpeg, png, jpg, gif.',
            'avatar.max'             => 'The avatar must not exceed 2 MB.',
        ];
    }
}
