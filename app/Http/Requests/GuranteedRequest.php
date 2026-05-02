<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GuranteedRequest extends FormRequest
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
            'heading' => 'required|string',
            'title' => 'required|string',
            'step_one' => 'required|string',
            'step_two' => 'required|string',
            'step_three' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            'heading.required' => 'The heading field is mandatory.',
            'heading.string' => 'The heading must be a string.',
            'title.required' => 'The title field is mandatory.',
            'title.string' => 'The title must be a string.',
            'step_one.required' => 'Step one is required.',
            'step_one.string' => 'Step one must be a string.',
            'step_two.required' => 'Step two is required.',
            'step_two.string' => 'Step two must be a string.',
            'step_three.required' => 'Step three is required.',
            'step_three.string' => 'Step three must be a string.',
        ];
    }

}
