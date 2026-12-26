<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDiscrepancyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check()
            && auth()->user()->role === 'receiver';
    }

    public function rules(): array
    {
        return [
            'type' => [
                'required',
                'string',
                'max:100',
            ],
            'description' => [
                'required',
                'string',
                'min:5',
                'max:5000',
            ],
        ];
    }
}
