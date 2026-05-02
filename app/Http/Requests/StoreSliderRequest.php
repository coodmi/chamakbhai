<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSliderRequest extends FormRequest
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
            // 'header' => 'required|max:255',
            'image' => 'required|mimes:png,jpg,jpeg,webp,svg,webp',
            // 'content' => 'required',
        ];
    }

    public function messages()
    {
        return [
            // 'header.required' => 'Slider Header text must given.',
            'image.required' => 'Slider Image must given.',
            // 'content.required' => 'Slider Content text must given.'
        ];
    }
}
