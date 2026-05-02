<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AnswearStoreRequest extends FormRequest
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
            'answer' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'answer.required' => 'Select a file before submit.',
            'answer.file' => 'The answer must be a valid file.',
            'answer.mimes' => 'The answer must be a file of type: pdf, doc, docx, jpg, jpeg, png.',
            'answer.max' => 'The answer file may not be larger than 2MB.',
        ];
    }
}
