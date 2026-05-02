<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentProfileUpdateRequest extends FormRequest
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
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'name' => 'required|string|max:255',
            'phone' => [
            'required',
            'string',
            'max:15',
            Rule::unique('students', 'phone')->ignore(auth()->guard('student')->id()), // Ignore current user
        ],
            'gender' => 'required|string|in:male,female',
            'address' => 'required|string|max:500',
            'qualification' => 'required|string|max:255'
        ];
    }

    public function messages()
    {
        return [

        ];
    }
}
