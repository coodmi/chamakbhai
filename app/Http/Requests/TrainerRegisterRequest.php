<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TrainerRegisterRequest extends FormRequest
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
            'first_name' => ['required', 'string', 'max:255'],
            'last_name'  => ['required', 'string', 'max:255'],
            'email'      => ['required', 'string', 'email', 'max:255', 'unique:trainers,email'],
            'phone'      => ['required', 'string', 'max:15', 'unique:trainers,phone'],
            'password'   => [
                                'required',
                                'confirmed',
                                'string',
                                'min:8',
                                'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/'
                            ],
            'password_confirmation' => ['required', 'string', 'min:8'],
        ];
    }

    public function messages()
    {
        return [
            'first_name.required' => 'The first name is required.',
            'first_name.string'   => 'The first name must be a valid string.',
            'first_name.max'      => 'The first name must not exceed 255 characters.',

            'last_name.required'  => 'The last name is required.',
            'last_name.string'    => 'The last name must be a valid string.',
            'last_name.max'       => 'The last name must not exceed 255 characters.',

            'email.required'      => 'The email address is required.',
            'email.email'         => 'Please provide a valid email address.',
            'email.max'           => 'The email address must not exceed 255 characters.',
            'email.unique'        => 'The email address is already taken. Please choose another one.',

            'phone.required'      => 'The phone number is required.',
            'phone.string'        => 'The phone number must be a valid string.',
            'phone.max'           => 'The phone number must not exceed 15 characters.',
            'phone.unique'        => 'The phone number is already taken. Please use another one.',

            'password.required'   => 'The password is required.',
            'password.string'     => 'The password must be a valid string.',
            'password.min'        => 'The password must be at least 8 characters long.',
            'password.regex'      => 'The password must include at least one number.',

            'retype_password.required'   => 'Please confirm your password.',
            'retype_password.string'     => 'The password confirmation must be a valid string.',
            'retype_password.min'        => 'The password confirmation must be at least 8 characters long.',
            'retype_password.regex'      => 'The password confirmation must include at least one number.',
        ];
    }
}