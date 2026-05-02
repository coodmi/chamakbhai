<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CouponUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $couponId = $this->route('coupon')->id;

        return [
            'code' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Z0-9]+$/',
                Rule::unique('coupons', 'code')->ignore($couponId)
            ],
            'discount_type' => [
                'required',
                Rule::in(['percentage', 'fixed'])
            ],
            'discount_value' => [
                'required',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) {
                    if ($this->discount_type === 'percentage' && $value > 100) {
                        $fail('Percentage discount cannot exceed 100%.');
                    }
                    if ($this->discount_type === 'fixed' && $value > 100000) {
                        $fail('Fixed discount amount is too high.');
                    }
                }
            ],
            'minimum_order_amount' => [
                'nullable',
                'numeric',
                'min:0'
            ],
            'usage_limit' => [
                'nullable',
                'integer',
                'min:1'
            ],
            'expiry_date' => [
                'nullable',
                'date',
                'after_or_equal:today'
            ],
            'description' => [
                'nullable',
                'string',
                'max:500'
            ],
            'is_active' => [
                'boolean'
            ]
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'code.required' => 'Coupon code is required.',
            'code.unique' => 'This coupon code already exists.',
            'code.regex' => 'Coupon code must contain only uppercase letters and numbers.',
            'discount_type.required' => 'Discount type is required.',
            'discount_type.in' => 'Discount type must be either percentage or fixed amount.',
            'discount_value.required' => 'Discount value is required.',
            'discount_value.min' => 'Discount value must be greater than 0.',
            'expiry_date.after_or_equal' => 'Expiry date cannot be in the past.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation()
    {
        $this->merge([
            'code' => strtoupper($this->code),
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}
