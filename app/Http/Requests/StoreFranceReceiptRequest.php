<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFranceReceiptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check()
            && auth()->user()->role === 'receiver';
    }

    public function rules(): array
    {
        return [
            'result' => [
                'required',
                Rule::in([
                    'received',
                    'received_with_exception',
                    'not_received',
                ]),
            ],

            'notes' => ['nullable', 'string', 'max:5000'],

            'discrepancy_type' => [
                'required_if:result,received_with_exception',
                'nullable',
                'string',
                'max:100',
            ],

            'discrepancy_description' => [
                'required_if:result,received_with_exception',
                'nullable',
                'string',
                'min:5',
                'max:255',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'discrepancy_type.required_if' =>
                'Select the type of discrepancy when confirming with exceptions.',

            'discrepancy_description.required_if' =>
                'Describe the discrepancy when confirming with exceptions.',
        ];
    }
}
