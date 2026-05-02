<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JobSeekerLoginRequest extends FormRequest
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
            'login_email' => ['required', 'email'],
            'login_password' => ['required', 'min:8'],
        ];
    }

    /**
     * Custom messages for validation errors.
     *
     * @return array<string, string>
     */
    public function messages()
    {
        return [
            'login_email.required' => 'The email field is required.',
            'login_email.email' => 'Please enter a valid email address.',
            'login_password.required' => 'The password field is required.',
            'login_password.min' => 'The password must be at least 8 characters.',
        ];
    }
}
