<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CounterUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'value' => 'required|integer|min:0',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'The title field is required.',
            'title.string' => 'The title must be a string.',
            'title.max' => 'The title may not be greater than 255 characters.',

            'value.required' => 'The value field is required.',
            'value.integer' => 'The value must be an integer.',
            'value.min' => 'The value must be a positive integer.',
        ];
    }
}
