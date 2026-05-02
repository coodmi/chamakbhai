<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResumeUploadRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Authorize request
    }

    public function rules()
    {
        return [
            'profile_picture' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'profile' => 'required|string',
            'phone' => 'required|string',
            'email' => 'required|email',
            'address' => 'required|string',
            'website' => 'nullable|string',
            'degree' => 'required|array',
            'institute' => 'required|array',
            'start' => 'required|array',
            'end' => 'nullable|array',
            'position' => 'required|array',
            'company' => 'required|array',
            'work_start' => 'required|array',
            'work_end' => 'nullable|array',
            'job_point_1' => 'required|array',
            'job_point_2' => 'required|array',
            'job_point_3' => 'required|array',
            'skills' => 'required|array',
            'language' => 'required|array',
            'fluency' => 'required|array',
        ];
    }

    public function messages()
    {
        return [
            'profile_picture.image' => 'The profile picture must be an image file.',
            'profile.required' => 'Profile information is required.',
            'phone.required' => 'Phone number is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please provide a valid email address.',
            'address.required' => 'Address is required.',
            'degree.required' => 'At least one degree is required.',
            'position.required' => 'At least one work experience position is required.',
            'skills.required' => 'Skills are required.',
            'language.required' => 'Languages are required.',
            'fluency.required' => 'Language fluency levels are required.',
        ];
    }
}
