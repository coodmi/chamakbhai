<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SalaryUpdateRequest extends FormRequest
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
            'from' => 'required|numeric|min:0',
            'to' => 'required|numeric|min:0|gt:from',
            'frequency' => 'required|in:monthly,yearly',
        ];
    }

    public function messages()
    {
        return [
            'from.required' => 'The "From" field is required.',
            'from.numeric' => 'The "From" field must be a number.',
            'from.min' => 'The "From" value must be at least 0.',

            'to.required' => 'The "To" field is required.',
            'to.numeric' => 'The "To" field must be a number.',
            'to.min' => 'The "To" value must be at least 0.',
            'to.gt' => 'The "To" value must be greater than the "From" value.',

            'frequency.required' => 'The frequency field is required.',
            'frequency.in' => 'The frequency must be either "Monthly" or "Yearly".',
        ];
    }
}
