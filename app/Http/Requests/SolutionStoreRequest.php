<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SolutionStoreRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'short_description' => 'required',
            'logo' => 'required|image',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Title field is required',
            'short_description.required' => 'Short description field is required',
            'logo.required' => 'Logo field is required',
            'logo.image' => 'Logo field is must be a image',
        ];
    }
}
