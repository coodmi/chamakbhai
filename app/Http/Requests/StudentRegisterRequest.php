<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentRegisterRequest extends FormRequest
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
            'email' => 'required|string|email|unique:students,email',
            'phone' => 'required|unique:students,phone',
            'password' => 'required|string|confirmed'
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'The first name is required.',
            'name.string'   => 'The first name must be a valid string.',
            'name.max'      => 'The first name must not exceed 255 characters.',

            'email.required'      => 'The email address is required.',
            'email.unique'        => 'The email address is already taken. Please choose another one.',

            'phone.required'      => 'The phone number is required.',
            'phone.string'        => 'The phone number must be a valid string.',
            'phone.unique'        => 'The phone number is already taken. Please use another one.',

            'password.required'   => 'The password is required.',
            'password.string'     => 'The password must be a valid string.',
        ];
    }
}
